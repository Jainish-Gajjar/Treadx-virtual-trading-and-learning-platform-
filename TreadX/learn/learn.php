<?php require_once __DIR__.'/../config/config.php'; require_database(); $page_title='Learning Hub'; include __DIR__.'/../config/page_top.php'; ?>
<main class="container">
  <div class="section-title reveal"><div><span class="tag">LEARNING HUB</span><h1>Learn trading step by step</h1><p class="muted">Short lessons, a candlestick visual and a quick quiz. Everything here is educational and virtual.</p></div><a class="ghost" href="../market/markets.php">Explore Markets →</a></div>
  <div class="learning-grid reveal">
    <section class="panel"><div class="lesson-list" id="lessonList">
      <button class="lesson-item active" data-lesson="0"><strong>01 · Markets</strong><span class="muted">Stocks, indices and exchanges</span></button>
      <button class="lesson-item" data-lesson="1"><strong>02 · Candlesticks</strong><span class="muted">Open, High, Low and Close</span></button>
      <button class="lesson-item" data-lesson="2"><strong>03 · Orders</strong><span class="muted">Virtual BUY and SELL flow</span></button>
      <button class="lesson-item" data-lesson="3"><strong>04 · Portfolio</strong><span class="muted">Holdings, value and practice P&amp;L</span></button>
    </div></section>
    <section class="panel lesson-content" id="lessonContent"><span class="tag">LESSON 1</span><h2>Markets</h2><p class="muted">A stock represents ownership in a company. An index groups selected securities to represent part of a market. TreadX shows Indian-market symbols and uses a virtual price engine for practice.</p><div class="notice">Tip: Start by comparing price, percentage change and the exchange before opening a chart.</div><div class="lesson-progress"><span id="lessonProgress"></span></div><p class="muted" id="lessonCounter">1 of 4</p></section>
  </div>
  <div class="section-title reveal"><div><span class="tag">KNOWLEDGE CHECK</span><h2>Take the beginner quiz</h2><p class="muted">Your score is stored only in this browser.</p></div></div>
  <section class="quiz-card reveal" id="quiz"><div id="quizBody"></div></section>
</main>
<script src="../assets/js/learn.js"></script><?php include __DIR__.'/../config/footer.php'; ?>