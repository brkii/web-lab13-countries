'use strict';
const form = document.querySelector('#search-form');
const input = document.querySelector('#country');
const results = document.querySelector('#results');
const statusText = document.querySelector('#status');
const count = document.querySelector('#result-count');
const button = document.querySelector('#search-button');
let currentRequest;
function element(tag, text, className) {
  const node = document.createElement(tag);
  node.textContent = text;
  if (className) node.className = className;
  return node;
}
function renderCountry(country) {
  const card = element('article', '', 'country-card');
  const top = element('div', '', 'card-top');
  top.append(element('span', country.code || 'WORLD', 'country-code'), element('span', country.region, 'region'));
  card.append(top, element('h3', country.name));
  const facts = document.createElement('dl');
  const values = [
    ['OFFICIAL NAME', country.officialName],
    ['LOCAL NAME', country.nativeName],
    ['REGION', country.region],
    ['NEIGHBOURING COUNTRIES', country.borders.join(', ') || 'No land borders']
  ];
  for (const [label, value] of values) {
    const row = document.createElement('div');
    row.append(element('dt', label), element('dd', value));
    facts.append(row);
  }
  card.append(facts);
  return card;
}
async function search() {
  if (!form.reportValidity()) return;
  currentRequest?.abort();
  const request = new AbortController();
  currentRequest = request;
  results.replaceChildren();
  results.setAttribute('aria-busy', 'true');
  count.textContent = '';
  statusText.textContent = 'Looking up your next discovery…';
  statusText.className = '';
  button.disabled = true;
  const timeout = setTimeout(() => request.abort(), 15000);
  try {
    const response = await fetch(`api/countries.php?name=${encodeURIComponent(input.value.trim())}`, { signal: request.signal });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Unable to load countries. Please try again.');
    if (currentRequest !== request) return;
    if (!Array.isArray(data.countries)) throw new Error('Unexpected response. Please try again.');
    results.replaceChildren(...data.countries.map(renderCountry));
    count.textContent = `${data.countries.length} ${data.countries.length === 1 ? 'COUNTRY' : 'COUNTRIES'}`;
    statusText.textContent = data.countries.length ? '' : 'No countries found. Choose another country.';
  } catch (error) {
    if (currentRequest !== request) return;
    statusText.textContent = error.name === 'AbortError' ? 'The request took too long. Please try again.' : error.message;
    statusText.className = 'error';
  } finally {
    clearTimeout(timeout);
    if (currentRequest === request) {
      results.setAttribute('aria-busy', 'false');
      button.disabled = false;
    }
  }
}
form.addEventListener('submit', event => { event.preventDefault(); search(); });
document.querySelectorAll('[data-country]').forEach(item => item.addEventListener('click', () => {
  input.value = item.dataset.country;
  search();
}));
search();
