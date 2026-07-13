'use strict';

const path = require('path');
const pt = require(path.join(__dirname, '..', 'locales', 'pt.json'));
const esOverrides = require(path.join(__dirname, '..', 'locales', 'es.json'));

const IDIOMAS = ['pt', 'es'];
const dicionarios = {
  pt,
  es: Object.assign({}, pt, esOverrides), // es herda do pt (array_replace do PHP)
};

function makeT(lang) {
  const dic = dicionarios[lang] || dicionarios.pt;
  return (chave) => (Object.prototype.hasOwnProperty.call(dic, chave) ? dic[chave] : chave);
}

function idiomaHtml(lang) {
  return lang === 'es' ? 'es' : 'pt-BR';
}

module.exports = { IDIOMAS, makeT, idiomaHtml };
