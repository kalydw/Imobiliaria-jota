'use strict';

const express = require('express');
const bcrypt = require('bcryptjs');
const repo = require('../repo');
const mw = require('../middleware');

const router = express.Router();

router.get('/login', (req, res) => {
  if (req.session.usuario) return res.redirect('/admin');
  res.render('login', { erro: null, usuarioInformado: '' });
});

router.post('/login', (req, res) => {
  if (req.session.usuario) return res.redirect('/admin');
  const usuarioInformado = String(req.body.usuario || '').trim();
  const senha = String(req.body.senha || '');
  const erroMsg = 'Usuário ou senha inválidos.';

  const falhar = () => res.status(401).render('login', { erro: erroMsg, usuarioInformado });

  if (!mw.validarCsrf(req)) return falhar();

  try {
    const admin = repo.buscarUsuarioPorLogin.get(usuarioInformado);
    if (!admin || !bcrypt.compareSync(senha, admin.senha_hash)) return falhar();

    repo.marcarUltimoLogin.run(admin.id);
    req.session.regenerate((err) => {
      if (err) return falhar();
      req.session.csrfToken = require('crypto').randomBytes(32).toString('hex');
      req.session.usuario = {
        id: admin.id,
        nome: admin.nome,
        usuario: admin.usuario,
        nivel: admin.nivel,
      };
      req.session.save(() => res.redirect('/admin'));
    });
  } catch (e) {
    console.error('[auth] falha no login:', e.message);
    falhar();
  }
});

function logout(req, res) {
  req.session.destroy(() => res.redirect('/login'));
}
router.get('/logout', logout);
router.post('/logout', logout);

module.exports = router;
