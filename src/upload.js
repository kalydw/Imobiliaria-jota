'use strict';

const fs = require('fs');
const path = require('path');
const crypto = require('crypto');
const multer = require('multer');
const config = require('./config');

const MIME_EXT = {
  'image/jpeg': 'jpg',
  'image/png': 'png',
  'image/webp': 'webp',
};
const EXT_OK = ['jpg', 'jpeg', 'png', 'webp'];

fs.mkdirSync(config.UPLOAD_IMOVEIS, { recursive: true });
fs.mkdirSync(config.UPLOAD_SITE, { recursive: true });

function nomeSeguro(mimetype, originalname) {
  let ext = MIME_EXT[mimetype];
  if (!ext) {
    const e = path.extname(originalname || '').slice(1).toLowerCase();
    ext = e === 'jpeg' ? 'jpg' : e;
  }
  return crypto.randomBytes(16).toString('hex') + '.' + ext;
}

function fileFilter(req, file, cb) {
  const ext = path.extname(file.originalname || '').slice(1).toLowerCase();
  if (!EXT_OK.includes(ext) || !MIME_EXT[file.mimetype]) {
    return cb(new Error('Arquivo inválido. Envie uma imagem JPG, PNG ou WEBP.'));
  }
  cb(null, true);
}

function storage(destDir) {
  return multer.diskStorage({
    destination: (req, file, cb) => cb(null, destDir),
    filename: (req, file, cb) => cb(null, nomeSeguro(file.mimetype, file.originalname)),
  });
}

const uploadImovel = multer({
  storage: storage(config.UPLOAD_IMOVEIS),
  limits: { fileSize: config.MAX_IMAGE_BYTES, files: 11 },
  fileFilter,
}).fields([
  { name: 'imagem_principal', maxCount: 1 },
  { name: 'fotos_adicionais', maxCount: 10 },
]);

const uploadHero = multer({
  storage: storage(config.UPLOAD_SITE),
  limits: { fileSize: config.MAX_IMAGE_BYTES, files: 1 },
  fileFilter,
}).single('imagem_hero');

// Caminho relativo guardado no banco (ex.: uploads/imoveis/abc.jpg).
function caminhoRelativoImovel(file) {
  return file ? 'uploads/imoveis/' + file.filename : null;
}
function caminhoRelativoHero(file) {
  return file ? 'uploads/site/' + file.filename : null;
}

function removerImagemLocal(caminho) {
  if (!caminho) return;
  caminho = String(caminho).replace(/\\/g, '/').trim();
  if (!/^uploads\/imoveis\/[a-zA-Z0-9._-]+$/.test(caminho)) return;
  const arquivo = path.join(config.ROOT, caminho);
  fs.promises.unlink(arquivo).catch(() => {});
}
function removerImagemHero(caminho) {
  if (!caminho) return;
  caminho = String(caminho).replace(/\\/g, '/').trim();
  if (!/^uploads\/site\/[a-f0-9]{32}\.(jpg|png|webp)$/.test(caminho)) return;
  const arquivo = path.join(config.ROOT, caminho);
  fs.promises.unlink(arquivo).catch(() => {});
}

module.exports = {
  uploadImovel,
  uploadHero,
  caminhoRelativoImovel,
  caminhoRelativoHero,
  removerImagemLocal,
  removerImagemHero,
};
