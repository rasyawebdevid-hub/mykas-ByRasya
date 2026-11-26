</section>
    <footer class="app-footer">
      <div class="footer-pill">
        <span class="footer-dot"></span>
        <span>© <?=date('Y')?> <b>MyKas</b> by Rasya</span>
        <span class="sep">•</span>
        <span>Kelola kas kelas dengan lebih mudah</span>
      </div>
    </footer>
  </main>

  <style>
    .app-footer {
      padding: 16px 24px 26px;
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: auto;
    }

    .footer-pill {
      display: inline-flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 10px 18px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.85);
      border: 1.5px solid var(--border, #e6e0f8);
      box-shadow: 0 8px 20px -12px rgba(124, 58, 237, 0.22);
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--muted, #5c5775);
      text-align: center;
    }

    .footer-pill b {
      color: var(--purple, #7c3aed);
      font-weight: 800;
    }

    .footer-pill .sep {
      color: var(--pink, #ec4899);
      font-weight: 800;
    }

    .footer-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--purple, #7c3aed), var(--pink, #ec4899));
      flex-shrink: 0;
    }

    @media (max-width: 860px) {
      .app-footer {
        padding: 14px 16px 22px;
      }
    }
  </style>

  <script src="assets/app.js"></script>
  <script>
    document.addEventListener('click', function (e) {
      const sidebar = document.getElementById('sidebar');
      const toggleBtn = document.querySelector('.mobile-menu');
      if (
        sidebar &&
        sidebar.classList.contains('show') &&
        !sidebar.contains(e.target) &&
        (!toggleBtn || !toggleBtn.contains(e.target))
      ) {
        sidebar.classList.remove('show');
      }
    });
  </script>
</body>
</html>