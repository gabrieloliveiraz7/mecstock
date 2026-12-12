<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>MecStock — Comercial EstoqueSimples</title>

  <link rel="stylesheet" href="css/style.css">
  <link rel="icon" href="assets/logo.png" type="image/png">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: #0A1220;
      color: #fff;
      background-image: radial-gradient(ellipse at 50% -20%, rgba(23, 105, 255, 0.12), transparent 60%);
    }

    .wrap {
      max-width: 1080px;
      margin: 0 auto;
      padding: 0 22px;
    }

    /* =========================
       NAVBAR
    ========================= */

    .nav {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 0;
      border-bottom: 1px solid rgba(255,255,255,0.06);
    }

    .nav-brand {
      font-size: 20px;
      font-weight: 800;
      letter-spacing: -0.5px;
    }

    .nav-brand span {
      color: #3D85FF;
    }

    .nav a.btn-entrar {
      background: linear-gradient(135deg, #1769FF, #3D85FF);
      color: #fff;
      text-decoration: none;
      font-size: 13px;
      font-weight: 600;
      padding: 10px 20px;
      border-radius: 9px;
      transition: all 0.25s ease;
      box-shadow: 0 4px 14px rgba(23, 105, 255, 0.35);
    }

    .nav a.btn-entrar:hover {
      background: linear-gradient(135deg, #0B4FCC, #1769FF);
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(23, 105, 255, 0.5);
    }


    /* =========================
       BANNER
    ========================= */

    .banner-home {
      position: relative;
      width: 100%;
      margin: 20px auto 16px;
      border-radius: 16px;
      overflow: hidden;
      /* sombra em camadas pra dar mais profundidade */
      box-shadow:
        0 4px 6px rgba(0, 0, 0, 0.15),
        0 12px 28px rgba(0, 0, 0, 0.35),
        0 24px 48px rgba(0, 20, 60, 0.25);
      border: 1px solid rgba(61, 133, 255, 0.12);
      transition: transform 0.35s ease, box-shadow 0.35s ease;
    }

    .banner-home::after {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: inherit;
      pointer-events: none;
      /* vinheta sutil nas bordas pra empurrar o olhar pro centro */
      background: radial-gradient(
        ellipse at center,
        transparent 55%,
        rgba(0, 0, 0, 0.22) 100%
      );
      z-index: 1;
    }

    .banner-home img {
      width: 100%;
      height: auto;
      display: block;
      transition: transform 0.5s ease;
    }

    .banner-home:hover {
      transform: translateY(-3px);
      box-shadow:
        0 8px 12px rgba(0, 0, 0, 0.18),
        0 18px 40px rgba(0, 0, 0, 0.4),
        0 32px 64px rgba(0, 30, 80, 0.3);
    }

    .banner-home:hover img {
      transform: scale(1.015);
    }


    /* =========================
       HERO
    ========================= */

    .hero {
      padding: 36px 0 32px;
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      gap: 28px;
      align-items: center;
    }

    .tag {
      display: inline-block;
      font-size: 12px;
      font-weight: 600;
      color: #7EB0FF;
      background: rgba(23,105,255,0.12);
      border: 1px solid rgba(23,105,255,0.25);
      padding: 5px 12px;
      border-radius: 20px;
      margin-bottom: 16px;
    }

    .hero h1 {
      font-size: 36px;
      font-weight: 800;
      line-height: 1.18;
      letter-spacing: -0.8px;
      margin-bottom: 14px;
    }

    .hero h1 em {
      font-style: normal;
      color: #3D85FF;
    }

    .hero-text {
      font-size: 15.5px;
      color: rgba(255,255,255,0.6);
      line-height: 1.6;
      max-width: 420px;
    }

    .hero-note {
      font-size: 13px;
      color: rgba(255,255,255,0.4);
      margin-top: 18px;
    }


    /* =========================
       PAINEL
    ========================= */

    .hero-panel {
      background: #111B2E;
      border: 1px solid rgba(61, 133, 255, 0.15);
      border-radius: 16px;
      padding: 24px 22px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
    }

    .hero-panel h3 {
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: rgba(255,255,255,0.4);
      margin-bottom: 14px;
      font-weight: 600;
    }

    .hero-panel li {
      list-style: none;
      font-size: 13.5px;
      color: rgba(255,255,255,0.78);
      padding: 10px 0;
      border-bottom: 1px solid rgba(255,255,255,0.06);
      display: flex;
      gap: 10px;
      line-height: 1.4;
    }

    .hero-panel li:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }

    .hero-panel li::before {
      content: "–";
      color: #F87171;
      font-weight: 700;
      flex-shrink: 0;
    }


    /* =========================
       EMPRESA
    ========================= */

    .empresa {
      background: #0E1828;
      border-top: 1px solid rgba(255,255,255,0.06);
      border-bottom: 1px solid rgba(255,255,255,0.06);
      padding: 28px 0;
    }

    .empresa h2 {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .empresa p {
      font-size: 14.5px;
      color: rgba(255,255,255,0.55);
      line-height: 1.65;
      max-width: 640px;
    }

    .empresa-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 32px;
      margin-top: 22px;
      justify-content: flex-start;
    }

    .empresa-meta div {
      min-width: auto;
    }

    .empresa-meta strong {
      display: block;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: rgba(255,255,255,0.35);
      margin-bottom: 4px;
    }

    .empresa-meta span {
      font-size: 14px;
      color: rgba(255,255,255,0.85);
      font-weight: 500;
    }


    /* =========================
       COMO FUNCIONA
    ========================= */

    .como {
      padding: 32px 0;
    }

    .como h2 {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 8px;
    }

    .como > .wrap > p.sub {
      font-size: 14px;
      color: rgba(255,255,255,0.45);
      margin-bottom: 20px;
    }

    .passos {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }

    .passo {
      background: #111B2E;
      border: 1px solid rgba(255,255,255,0.07);
      border-radius: 14px;
      padding: 22px 20px;
      transition: all 0.3s ease;
    }

    .passo:hover {
      transform: translateY(-4px);
      border-color: rgba(61, 133, 255, 0.35);
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.3);
    }

    .passo-num {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 36px;
      height: 36px;
      font-size: 14px;
      font-weight: 800;
      color: #3D85FF;
      background: rgba(61, 133, 255, 0.12);
      border: 1px solid rgba(61, 133, 255, 0.25);
      border-radius: 10px;
      margin-bottom: 14px;
      letter-spacing: -0.5px;
    }

    .passo h3 {
      font-size: 15px;
      font-weight: 650;
      margin-bottom: 6px;
    }

    .passo p {
      font-size: 13px;
      color: rgba(255,255,255,0.5);
      line-height: 1.5;
    }


    /* =========================
       DIFERENCIAL
    ========================= */

    .diff {
      padding: 0 0 32px;
    }

    .diff-box {
      background: linear-gradient(145deg, #13233F 0%, #0E1828 100%);
      border: 1px solid rgba(61, 133, 255, 0.22);
      border-radius: 16px;
      padding: 32px 28px;
      box-shadow: 0 10px 32px rgba(0, 0, 0, 0.3);
      position: relative;
      overflow: hidden;
    }

    .diff-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 100%;
      background: linear-gradient(to bottom, #3D85FF, transparent);
      border-radius: 4px 0 0 4px;
    }

    .diff-box h2 {
      font-size: 19px;
      font-weight: 700;
      margin-bottom: 12px;
    }

    .diff-box p {
      font-size: 14.5px;
      color: rgba(255,255,255,0.58);
      line-height: 1.65;
      max-width: 720px;
    }

    .diff-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 20px;
    }

    .diff-tags span {
      font-size: 12px;
      font-weight: 600;
      background: rgba(23, 105, 255, 0.13);
      color: #8BB4FF;
      padding: 7px 14px;
      border-radius: 20px;
      border: 1px solid rgba(61, 133, 255, 0.18);
      transition: all 0.2s ease;
    }

    .diff-tags span:hover {
      background: rgba(23, 105, 255, 0.22);
      border-color: rgba(61, 133, 255, 0.35);
    }


    /* =========================
       FOOTER
    ========================= */

    .footer {
      margin-top: 20px;
      background: #080E18;
      border-top: 1px solid rgba(61, 133, 255, 0.12);
      padding: 32px 0;
    }

    .footer-content {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 30px;
    }

    .footer-brand {
      font-size: 18px;
      font-weight: 800;
      letter-spacing: -0.5px;
    }

    .footer-brand span {
      color: #3D85FF;
    }

    .footer-info {
      margin-top: 5px;
      font-size: 12px;
      color: rgba(255,255,255,0.38);
    }

    .footer-right {
      text-align: right;
      font-size: 12px;
      color: rgba(255,255,255,0.38);
      line-height: 1.6;
    }

    .footer-right strong {
      color: rgba(255,255,255,0.65);
    }


    /* =========================
       RESPONSIVO
    ========================= */

    @media (max-width: 800px) {

      .hero {
        grid-template-columns: 1fr;
        gap: 28px;
        padding: 36px 0 40px;
      }

      .hero h1 {
        font-size: 28px;
      }

      .passos {
        grid-template-columns: 1fr;
      }

      .wrap {
        padding: 0 20px;
      }

      .footer-content {
        flex-direction: column;
        align-items: flex-start;
      }

      .footer-right {
        text-align: left;
      }
    }
  </style>

  <style>
    .skip-link { position:absolute; left:12px; top:-60px; z-index:1000; padding:10px 14px; color:#fff; background:#0B1F3A; border-radius:4px; }
    .skip-link:focus { top:12px; }
    body { background: #F4F6F8; background-image: none; color: #253244; }
    .nav { border-bottom: 1px solid #E1E6EC; }
    .nav-brand { color: #0B1F3A; }
    .nav-brand span { color: #1769FF; }
    .nav a.btn-entrar { background: #1769FF; border: 1px solid #1769FF; border-radius: 5px; box-shadow: none; }
    .nav a.btn-entrar:hover { background: #0B4FCC; border-color: #0B4FCC; transform: none; box-shadow: none; }
    .banner-home { border: 1px solid #DDE3EA; border-radius: 6px; box-shadow: none; transition: none; }
    .banner-home::after { display: none; }
    .banner-home:hover { transform: none; box-shadow: none; }
    .banner-home img { transition: none; }
    .banner-home:hover img { transform: none; }
    .hero { padding: 46px 0 42px; gap: 34px; }
    .hero h1 { color: #1D2B3A; font-size: clamp(27px, 3.2vw, 36px); letter-spacing: -.55px; }
    .hero h1 em { color: #1769FF; }
    .tag { color: #0B4FCC; background: #EAF1FF; border: 1px solid #D5E3FF; border-radius: 4px; }
    .hero-text { color: #526174; }
    .hero-note { color: #748194; }
    .hero-panel { background: #fff; border: 1px solid #DFE5EC; border-radius: 7px; box-shadow: none; }
    .hero-panel h3 { color: #667384; }
    .hero-panel li { color: #354255; border-bottom-color: #EDF0F3; }
    .hero-panel li::before { color: #1769FF; }
    .empresa { background: #fff; border-top: 1px solid #E1E6EC; border-bottom: 1px solid #E1E6EC; }
    .empresa h2, .como h2 { color: #1F2D3D; }
    .empresa p, .como > .wrap > p.sub { color: #5E6C7D; }
    .empresa-meta strong { color: #6B7888; }
    .empresa-meta span { color: #344255; }
    .passo { background: #fff; border: 1px solid #DFE5EC; border-radius: 6px; box-shadow: none; transition: border-color .15s ease; }
    .passo:hover { transform: none; border-color: #AFC7F5; box-shadow: none; }
    .passo-num { color: #1769FF; background: #EEF4FF; border: 1px solid #D8E6FF; border-radius: 5px; }
    .passo h3 { color: #263447; }
    .passo p { color: #637184; }
    .diff-box { background: #fff; border: 1px solid #DFE5EC; border-radius: 7px; box-shadow: none; }
    .diff-box::before { background: #1769FF; }
    .diff-box h2 { color: #1F2D3D; }
    .diff-box p { color: #5E6C7D; }
    .diff-tags span { color: #174D9D; background: #EEF4FF; border: 1px solid #D8E6FF; border-radius: 4px; transition: none; }
    .diff-tags span:hover { background: #E5EEFF; border-color: #C7D9FB; }
    .footer { background: #fff; border-top: 1px solid #DFE5EC; }
    .footer-brand { color: #0B1F3A; }
    .footer-brand span { color: #1769FF; }
    .footer-info, .footer-right { color: #637184; }
    .footer-right strong { color: #344255; }
    a:focus-visible { outline: 3px solid rgba(23,105,255,.42); outline-offset: 3px; }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { transition: none !important; animation: none !important; } }
  </style>

  <style>
    /* MECSTOCK — página inicial: azul acinzentado com mais profundidade */
    body {
      background-color: #DCE6F1;
      background-image:
        radial-gradient(ellipse at 8% 12%, rgba(23,105,255,.075), transparent 34%),
        radial-gradient(ellipse at 92% 48%, rgba(11,31,58,.045), transparent 38%);
      color: #26384D;
    }

    .nav {
      border-bottom-color: #C6D3E1;
    }

    /* Painel de contexto: azul acinzentado, em vez de branco puro */
    .hero-panel {
      background: #E8F0F8;
      border-color: #C9D7E6;
      box-shadow: 0 3px 10px rgba(28, 53, 82, .055);
    }

    .hero-panel h3 { color: #60758D; }
    .hero-panel li {
      color: #344B64;
      border-bottom-color: #D5E0EB;
    }

    /* Faixa institucional alternada para quebrar a uniformidade */
    .empresa {
      background: #D1DDE9;
      border-top: 1px solid #C2D0DF;
      border-bottom: 1px solid #C2D0DF;
    }

    .empresa h2 { color: #1B3048; }
    .empresa p { color: #50657C; }
    .empresa-meta strong { color: #637991; }
    .empresa-meta span { color: #2F465F; }

    /* Seção de etapas com superfície fria e cartões discretos */
    .como {
      background: #DCE6F1;
    }

    .como h2 { color: #1B3048; }
    .como > .wrap > p.sub { color: #60758D; }

    .passo {
      background: #EAF1F8;
      border-color: #C9D7E6;
      box-shadow: 0 2px 7px rgba(28, 53, 82, .045);
    }

    .passo:hover {
      border-color: #9FB9D8;
      box-shadow: 0 4px 11px rgba(28, 53, 82, .07);
    }

    .passo h3 { color: #263D56; }
    .passo p { color: #5D7188; }

    /* Diferencial com um tom ligeiramente mais fechado */
    .diff-box {
      background: #E5EDF6;
      border-color: #C5D4E4;
      box-shadow: 0 3px 10px rgba(28, 53, 82, .05);
    }

    .diff-box h2 { color: #1B3048; }
    .diff-box p { color: #536980; }

    /* Rodapé escuro recupera a presença da cor institucional */
    .footer {
      background: #0B1F3A;
      border-top: 3px solid #1769FF;
    }

    .footer-brand { color: #F2F6FC; }
    .footer-brand span { color: #4D91FF; }
    .footer-info, .footer-right { color: #AABBD0; }
    .footer-right strong { color: #E5EDF7; }

    @media (max-width: 800px) {
      body {
        background-image:
          radial-gradient(ellipse at 10% 8%, rgba(23,105,255,.06), transparent 42%);
      }
      .empresa { background: #D5E1ED; }
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
      }
    }
  </style>


  <style>
    /* REFINO VISUAL — mais personalidade sem alterar a paleta aprovada */
    body {
      background-color: #D8E3EF;
      background-image:
        linear-gradient(rgba(75, 112, 153, .035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(75, 112, 153, .035) 1px, transparent 1px),
        radial-gradient(ellipse at 12% 16%, rgba(23,105,255,.10), transparent 32%),
        radial-gradient(ellipse at 88% 60%, rgba(11,31,58,.07), transparent 36%);
      background-size: 32px 32px, 32px 32px, auto, auto;
      background-attachment: fixed;
    }

    .nav {
      background: rgba(232, 240, 248, .88);
      border-bottom: 1px solid #BFCFDF;
      position: relative;
    }
    .nav::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -1px;
      width: 92px;
      height: 3px;
      background: #1769FF;
    }
    .nav-brand { letter-spacing: -.7px; }

    .banner-home {
      overflow: hidden;
      border: 1px solid #AFC1D4;
      box-shadow: 0 9px 24px rgba(15, 42, 72, .13);
      position: relative;
    }
    .banner-home::before {
      content: "";
      position: absolute;
      z-index: 1;
      inset: 0;
      pointer-events: none;
      border: 1px solid rgba(255,255,255,.16);
      border-radius: inherit;
    }

    .hero {
      position: relative;
      padding-top: 58px;
      padding-bottom: 62px;
      align-items: center;
    }
    .hero > div:first-child {
      position: relative;
      padding-left: 20px;
    }
    .hero > div:first-child::before {
      content: "";
      position: absolute;
      left: 0;
      top: 4px;
      bottom: 4px;
      width: 3px;
      background: linear-gradient(to bottom, #1769FF 0 42%, rgba(23,105,255,.12) 42% 100%);
      border-radius: 3px;
    }
    .tag {
      background: #DCE9FA;
      border-color: #B8D0F0;
      color: #124DAA;
      font-weight: 700;
      letter-spacing: .015em;
    }
    .hero h1 {
      max-width: 620px;
      font-size: clamp(30px, 3.5vw, 42px);
      line-height: 1.12;
      letter-spacing: -1.05px;
    }
    .hero-text {
      max-width: 570px;
      font-size: 16px;
      line-height: 1.75;
      color: #455D77;
    }
    .hero-note {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      margin-top: 8px;
      padding: 8px 11px;
      color: #31506F;
      background: rgba(237,243,250,.72);
      border: 1px solid #C7D6E5;
      border-radius: 4px;
    }
    .hero-note::before {
      content: "";
      width: 7px;
      height: 7px;
      flex: 0 0 7px;
      border-radius: 50%;
      background: #39816B;
      box-shadow: 0 0 0 3px rgba(57,129,107,.13);
    }

    /* Painel escuro cria um ponto de contraste e reforça o tema de gestão. */
    .hero-panel {
      position: relative;
      overflow: hidden;
      padding: 27px 27px 24px;
      background: #102B49;
      border: 1px solid #234666;
      border-radius: 7px;
      box-shadow: 0 10px 24px rgba(11,31,58,.16);
    }
    .hero-panel::before {
      content: "";
      position: absolute;
      width: 150px;
      height: 150px;
      right: -65px;
      top: -75px;
      border: 1px solid rgba(76,145,255,.25);
      border-radius: 50%;
      box-shadow: 0 0 0 18px rgba(76,145,255,.045), 0 0 0 38px rgba(76,145,255,.035);
      pointer-events: none;
    }
    .hero-panel h3 {
      position: relative;
      color: #91B9EA;
      font-size: 11px;
      font-weight: 750;
      letter-spacing: .10em;
      text-transform: uppercase;
    }
    .hero-panel li {
      position: relative;
      color: #E2EBF6;
      border-bottom-color: rgba(207,224,243,.15);
      line-height: 1.55;
      padding-top: 13px;
      padding-bottom: 13px;
    }
    .hero-panel li::before { color: #55A0FF; }

    .empresa {
      position: relative;
      overflow: hidden;
      background: #C9D7E6;
      border-top: 1px solid #B6C8DA;
      border-bottom: 1px solid #B6C8DA;
    }
    .empresa::before {
      content: "";
      position: absolute;
      top: 0;
      left: max(0px, calc((100vw - 1060px) / 2));
      width: 4px;
      height: 100%;
      background: #1769FF;
      opacity: .9;
    }
    .empresa .wrap { padding-top: 52px; padding-bottom: 54px; }
    .empresa h2, .como h2 {
      font-size: clamp(24px, 2.5vw, 31px);
      letter-spacing: -.65px;
      line-height: 1.2;
    }
    .empresa p {
      max-width: 820px;
      line-height: 1.8;
    }
    .empresa-meta {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 0;
      margin-top: 30px;
      padding: 17px 0;
      border-top: 1px solid #B2C3D5;
      border-bottom: 1px solid #B2C3D5;
    }
    .empresa-meta > div {
      padding: 4px 18px;
      border-right: 1px solid #B2C3D5;
    }
    .empresa-meta > div:first-child { padding-left: 0; }
    .empresa-meta > div:last-child { border-right: 0; }
    .empresa-meta strong {
      display: block;
      margin-bottom: 7px;
      color: #60758D;
      font-size: 10px;
      letter-spacing: .09em;
      text-transform: uppercase;
    }
    .empresa-meta span {
      display: block;
      color: #243D57;
      font-size: 13px;
      font-weight: 650;
    }

    .como {
      position: relative;
      overflow: hidden;
      background: #DCE6F1;
    }
    .como .wrap { padding-top: 58px; padding-bottom: 64px; }
    .como h2::after {
      content: "";
      display: block;
      width: 46px;
      height: 3px;
      margin-top: 14px;
      background: #1769FF;
    }
    .como > .wrap > p.sub {
      margin-top: 12px;
      margin-bottom: 20px;
    }
    .passos {
      gap: 16px;
    }
    .passo {
      position: relative;
      overflow: hidden;
      min-height: 190px;
      padding: 23px 22px 25px;
      background: #EAF1F8;
      border: 1px solid #C3D2E2;
      border-radius: 6px;
      box-shadow: 0 4px 12px rgba(25,52,82,.055);
    }
    .passo::after {
      content: "";
      position: absolute;
      right: 0;
      bottom: 0;
      width: 42px;
      height: 3px;
      background: #1769FF;
      opacity: .75;
    }
    .passo-num {
      display: inline-flex;
      min-width: 38px;
      height: 32px;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: .06em;
      background: #D8E7FA;
      border-color: #BDD2EF;
    }
    .passo h3 { margin-top: 19px; font-size: 16px; }
    .passo p { line-height: 1.7; }

    .diff {
      padding: 10px 0 62px;
      background: #DCE6F1;
    }
    .diff-box {
      position: relative;
      overflow: hidden;
      padding: 34px 38px;
      background: #102B49;
      border: 1px solid #234666;
      border-radius: 7px;
      box-shadow: 0 10px 24px rgba(11,31,58,.12);
    }
    .diff-box::before {
      width: 5px;
      background: #1769FF;
    }
    .diff-box::after {
      content: "";
      position: absolute;
      width: 240px;
      height: 240px;
      right: -110px;
      bottom: -155px;
      border: 1px solid rgba(83,151,255,.22);
      border-radius: 50%;
      box-shadow: 0 0 0 22px rgba(83,151,255,.045), 0 0 0 48px rgba(83,151,255,.03);
      pointer-events: none;
    }
    .diff-box h2 {
      position: relative;
      color: #F0F5FC;
      font-size: clamp(22px, 2.4vw, 29px);
    }
    .diff-box p {
      position: relative;
      max-width: 850px;
      color: #C4D3E4;
      line-height: 1.8;
    }
    .diff-tags { position: relative; }
    .diff-tags span {
      color: #DCEBFF;
      background: rgba(23,105,255,.17);
      border: 1px solid rgba(100,160,255,.34);
    }

    .footer {
      background: #0B1F3A;
      border-top: 3px solid #1769FF;
    }

    @media (max-width: 800px) {
      .hero { padding-top: 38px; padding-bottom: 42px; }
      .hero > div:first-child { padding-left: 15px; }
      .empresa-meta { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .empresa-meta > div:nth-child(2) { border-right: 0; }
      .empresa-meta > div:nth-child(n+3) { margin-top: 14px; }
      .diff-box { padding: 27px 24px; }
    }
    @media (max-width: 480px) {
      .empresa-meta { grid-template-columns: 1fr 1fr; }
      .empresa-meta > div { padding-left: 10px; padding-right: 10px; }
      .empresa-meta > div:nth-child(odd) { padding-left: 0; }
      .passo { min-height: 0; }
    }
  </style>


<style>/* MECSTOCK — retorno ao azul */
/* MECSTOCK — retorno ao azul, com profundidade */
body{background-color:#BFD2E7;background-image:linear-gradient(135deg,rgba(255,255,255,.13),transparent 42%),radial-gradient(ellipse at 8% 15%,rgba(23,105,255,.18),transparent 34%),radial-gradient(ellipse at 92% 72%,rgba(11,31,58,.12),transparent 38%);background-attachment:fixed;color:#203750}
.nav{background:rgba(191,210,231,.94);border-bottom:1px solid #9FB6D0;box-shadow:0 4px 16px rgba(11,31,58,.055);backdrop-filter:blur(8px)}
.nav::after{width:118px;height:3px;background:#1769FF}
.nav-brand{color:#0B1F3A}
.nav a.btn-entrar{background:#1769FF;border-color:#1769FF;box-shadow:0 4px 10px rgba(23,105,255,.22)}
.nav a.btn-entrar:hover{background:#0B4FCC;box-shadow:0 5px 13px rgba(23,105,255,.25)}
.banner-home{border:1px solid #8FAAC8;box-shadow:0 13px 28px rgba(11,31,58,.19)}
.hero{padding-top:62px;padding-bottom:68px}
.hero h1{color:#102B49}.hero h1 em{color:#1769FF}.hero-text{color:#344F6C}
.hero-note{color:#254767;background:rgba(229,239,249,.58);border-color:#AFC4DA;box-shadow:inset 0 1px 0 rgba(255,255,255,.45)}
.tag{color:#0B4FCC;background:#D7E6F8;border-color:#AFC9E9;box-shadow:0 2px 6px rgba(11,31,58,.045)}
.hero-panel{background:linear-gradient(145deg,#153858,#0B1F3A);border:1px solid #315777;box-shadow:0 12px 25px rgba(11,31,58,.20)}
.hero-panel::before{border-color:rgba(89,158,255,.34);box-shadow:0 0 0 18px rgba(89,158,255,.06),0 0 0 38px rgba(89,158,255,.04)}
.empresa{background:linear-gradient(110deg,#AFC6DE 0%,#C5D7E9 52%,#AFC6DE 100%);border-top:1px solid #91AAC4;border-bottom:1px solid #91AAC4}
.empresa::before{background:#1769FF;width:5px}.empresa h2{color:#102B49}.empresa p{color:#3D5874}
.empresa-meta{border-top-color:#9CB3CB;border-bottom-color:#9CB3CB}.empresa-meta>div{border-right-color:#9CB3CB}
.empresa-meta strong{color:#526D89}.empresa-meta span{color:#173653}
.como{background:radial-gradient(ellipse at 100% 0%,rgba(23,105,255,.10),transparent 34%),#BFD2E7}
.como h2{color:#102B49}.como>.wrap>p.sub{color:#49637F}
.como h2::after{width:54px;background:linear-gradient(90deg,#1769FF,#65A4FF)}
.passo{background:linear-gradient(155deg,#DCE8F4,#C9D9EA);border-color:#A5BCD4;box-shadow:0 7px 17px rgba(11,31,58,.085),inset 0 1px 0 rgba(255,255,255,.55)}
.passo:hover{border-color:#6E9BD0;box-shadow:0 10px 20px rgba(11,31,58,.12);transform:translateY(-2px)}
.passo-num{color:#0B4FCC;background:#BBD3F0;border-color:#94B7E2}.passo h3{color:#173653}.passo p{color:#49627D}
.diff{background:#BFD2E7;padding-top:12px}
.diff-box{background:linear-gradient(125deg,#153858,#0B1F3A 75%);border-color:#315777;box-shadow:0 13px 27px rgba(11,31,58,.18)}
.diff-box::before{background:#1769FF}.diff-box h2{color:#F1F6FC}.diff-box p{color:#C6D7E9}
.diff-tags span{color:#E4F0FF;background:rgba(23,105,255,.20);border-color:rgba(111,170,255,.38)}
.diff-tags span:hover{background:rgba(23,105,255,.30);border-color:rgba(140,188,255,.55)}
.footer{background:#081A30;border-top:4px solid #1769FF}
@media(max-width:800px){body{background-attachment:scroll}.nav{background:#BFD2E7}.empresa{background:linear-gradient(110deg,#AFC6DE,#C5D7E9)}.passo{background:#D5E3F1}}
@media(prefers-reduced-motion:reduce){.passo:hover{transform:none}}
</style>


<style>
/* MECSTOCK — fundo discreto e uniforme */
body {
  background-color: #BFD2E7 !important;
  background-image: none !important;
  background-attachment: scroll !important;
}
@media (max-width: 800px) {
  body { background-color: #BFD2E7 !important; }
}
</style>

</head>

<body>

  <a class="skip-link" href="#conteudo-principal">Pular para o conteúdo</a>
  <div class="wrap">

    <!-- NAVBAR -->
    <nav class="nav" aria-label="Navegação principal">
      <div class="nav-brand">
        MEC<span>STOCK</span>
      </div>

      <a href="login.php" class="btn-entrar">
        Acessar sistema
      </a>
    </nav>


    <!-- BANNER -->
    <section class="banner-home">
      <img
        src="img/banner_mecstock.png"
        alt="MecStock - Controle de estoque"
      >
    </section>


    <!-- HERO -->
    <section class="hero" id="conteudo-principal">

      <div>

        <div class="tag">
          Uso interno · Comercial EstoqueSimples
        </div>

        <h1>
          O depósito organizado,<br>
          <em>sem planilha solta.</em>
        </h1>

        <p class="hero-text">
          Sistema criado para a Comercial EstoqueSimples controlar produtos,
          entradas e saídas em um só lugar — e avisar quando o estoque está acabando.
        </p>

        <p class="hero-note">
          Acesso somente para a equipe autorizada da empresa.
        </p>

      </div>


      <div class="hero-panel">

        <h3>
          Antes do MecStock
        </h3>

        <ul>
          <li>Controle em cadernos e planilhas por funcionário</li>
          <li>Registro diferente do que tinha no depósito</li>
          <li>Produto acabava e a venda era perdida</li>
          <li>Compra repetida do que já estava em estoque</li>
        </ul>

      </div>

    </section>

  </div>


  <!-- EMPRESA -->
  <section class="empresa">

    <div class="wrap">

      <h2>
        Feito para a Comercial EstoqueSimples
      </h2>

      <p>
        A empresa revende diversos produtos e precisava sair do controle manual.
        O MecStock nasceu a partir dessa demanda real: cadastrar produtos,
        registrar movimentações e acompanhar o estoque mínimo sem depender de
        anotações espalhadas.
      </p>

      <div class="empresa-meta">

        <div>
          <strong>Empresa</strong>
          <span>Comercial EstoqueSimples</span>
        </div>

        <div>
          <strong>Proprietário</strong>
          <span>Marcos Vinícius Teixeira</span>
        </div>

        <div>
          <strong>Sistema</strong>
          <span>MecStock</span>
        </div>

        <div>
          <strong>Tipo</strong>
          <span>Uso interno</span>
        </div>

      </div>

    </div>

  </section>


  <!-- COMO FUNCIONA -->
  <section class="como">

    <div class="wrap">

      <h2>
        Como a equipe usa no dia a dia
      </h2>

      <p class="sub">
        Fluxo simples, pensado para o depósito.
      </p>

      <div class="passos">

        <div class="passo">

          <div class="passo-num">
            01
          </div>

          <h3>
            Cadastra o produto
          </h3>

          <p>
            Código, nome, categoria, localização e estoque mínimo ficam centralizados.
          </p>

        </div>


        <div class="passo">

          <div class="passo-num">
            02
          </div>

          <h3>
            Registra entrada e saída
          </h3>

          <p>
            Cada movimentação entra no sistema na hora, sem planilha paralela.
          </p>

        </div>


        <div class="passo">

          <div class="passo-num">
            03
          </div>

          <h3>
            Acompanha o alerta
          </h3>

          <p>
            Quando a quantidade chega no mínimo, o status muda para estoque baixo.
          </p>

        </div>

      </div>

    </div>

  </section>


  <!-- DIFERENCIAL -->
  <section class="diff">

    <div class="wrap">

      <div class="diff-box">

        <h2>
          O que esse sistema resolve de verdade
        </h2>

        <p>
          Não é um estoque genérico para qualquer empresa. Foi montado em cima
          do problema descrito pela Comercial EstoqueSimples: divergência de
          registros, falta de aviso e capital parado em compra desnecessária.
          O foco é a operação interna do depósito, com login restrito à equipe.
        </p>

        <div class="diff-tags">

          <span>Cadastro centralizado</span>
          <span>Entrada e saída</span>
          <span>Estoque mínimo</span>
          <span>Acesso restrito</span>
          <span>Relatórios</span>

        </div>

      </div>

    </div>

  </section>


  <!-- FOOTER -->
  <footer class="footer">

    <div class="wrap">

      <div class="footer-content">

        <div>

          <div class="footer-brand">
            MEC<span>STOCK</span>
          </div>

          <p class="footer-info">
            Sistema de controle de estoque · Uso interno
          </p>

        </div>


        <div class="footer-right">

          <div>
            <strong>Comercial EstoqueSimples</strong>
          </div>

          <div>
            Proprietário: Marcos Vinícius Teixeira
          </div>

          <div>
            © 2026 MecStock
          </div>

        </div>

      </div>

    </div>

  </footer>

</body>
</html>