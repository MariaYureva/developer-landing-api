<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('contact.owner_name') }} — Full-stack разработчик</title>
    <style>
        :root {
            --bg: #0c0e14;
            --bg-soft: #12151f;
            --card: #151928;
            --border: #232a3d;
            --text: #e8ebf2;
            --muted: #9aa3b8;
            --accent: #ffb454;
            --accent-ink: #1a1206;
            --green: #4ade80;
            --amber: #fbbf24;
            --red: #f87171;
            --radius: 14px;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        .mono {
            font-family: ui-monospace, "SF Mono", "JetBrains Mono", "Fira Code", monospace;
        }

        a { color: inherit; }

        .container {
            width: 100%;
            max-width: 1040px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* --- Nav --- */
        nav {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(12, 14, 20, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }
        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }
        .brand {
            font-weight: 700;
            letter-spacing: -0.02em;
            font-size: 17px;
            text-decoration: none;
        }
        .brand span { color: var(--accent); }
        .nav-links { display: flex; gap: 26px; align-items: center; }
        .nav-links a {
            text-decoration: none;
            color: var(--muted);
            font-size: 14px;
            transition: color .15s;
        }
        .nav-links a:hover { color: var(--text); }
        .nav-links .badge {
            border: 1px solid var(--border);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 13px;
        }
        @media (max-width: 640px) { .nav-links a:not(.badge) { display: none; } }

        /* --- Hero --- */
        header.hero {
            position: relative;
            overflow: hidden;
            padding: 110px 0 90px;
        }
        header.hero::before {
            content: "";
            position: absolute;
            top: -180px; left: 50%;
            width: 620px; height: 620px;
            transform: translateX(-50%);
            background: radial-gradient(circle, rgba(255, 180, 84, 0.16), transparent 62%);
            pointer-events: none;
        }
        .eyebrow {
            color: var(--accent);
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        h1 {
            font-size: clamp(34px, 6vw, 58px);
            line-height: 1.05;
            letter-spacing: -0.03em;
            margin: 0 0 20px;
            font-weight: 800;
        }
        h1 .grad {
            background: linear-gradient(120deg, var(--accent), #ff8a5b);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .lead {
            font-size: clamp(16px, 2.4vw, 20px);
            color: var(--muted);
            max-width: 620px;
            margin: 0 0 32px;
        }
        .cta-row { display: flex; gap: 14px; flex-wrap: wrap; }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 600;
            padding: 13px 24px;
            border-radius: 10px;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform .1s, background .15s, border-color .15s;
        }
        .btn:active { transform: translateY(1px); }
        .btn-primary { background: var(--accent); color: var(--accent-ink); }
        .btn-primary:hover { background: #ffc06b; }
        .btn-ghost { border-color: var(--border); color: var(--text); }
        .btn-ghost:hover { border-color: var(--accent); }

        .stats {
            display: flex;
            gap: 40px;
            margin-top: 56px;
            flex-wrap: wrap;
        }
        .stat .num { font-size: 30px; font-weight: 800; letter-spacing: -0.02em; }
        .stat .lbl { color: var(--muted); font-size: 13px; }

        /* --- Sections --- */
        section { padding: 72px 0; }
        .section-head { margin-bottom: 40px; }
        .section-head .eyebrow { margin-bottom: 12px; }
        .section-head h2 {
            font-size: clamp(26px, 4vw, 36px);
            letter-spacing: -0.02em;
            margin: 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 26px;
            transition: border-color .15s, transform .15s;
        }
        .card:hover { border-color: #33405c; transform: translateY(-3px); }
        .card .ic { font-size: 26px; margin-bottom: 14px; }
        .card h3 { margin: 0 0 8px; font-size: 18px; }
        .card p { margin: 0; color: var(--muted); font-size: 15px; }

        /* --- Contact --- */
        .contact-wrap {
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            gap: 44px;
            align-items: start;
        }
        @media (max-width: 780px) { .contact-wrap { grid-template-columns: 1fr; gap: 32px; } }
        .contact-info p { color: var(--muted); }
        .contact-info .item { margin-top: 18px; }
        .contact-info .item .k { font-size: 13px; color: var(--accent); }
        .contact-info .item .v { font-size: 16px; }

        form {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px;
        }
        .field { margin-bottom: 18px; }
        .field label {
            display: block;
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 7px;
        }
        .field label .req { color: var(--accent); }
        .field input,
        .field textarea {
            width: 100%;
            background: var(--bg-soft);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font: inherit;
            font-size: 15px;
            padding: 12px 14px;
            transition: border-color .15s, box-shadow .15s;
        }
        .field input:focus,
        .field textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(255, 180, 84, 0.15);
        }
        .field textarea { resize: vertical; min-height: 110px; }
        .field.invalid input,
        .field.invalid textarea { border-color: var(--red); }
        .field .err {
            display: none;
            color: var(--red);
            font-size: 13px;
            margin-top: 6px;
        }
        .field.invalid .err { display: block; }

        button[type=submit] {
            width: 100%;
            justify-content: center;
            font-size: 15px;
        }
        button[type=submit]:disabled { opacity: .6; cursor: not-allowed; }
        .spinner {
            width: 16px; height: 16px;
            border: 2px solid rgba(26,18,6,.35);
            border-top-color: var(--accent-ink);
            border-radius: 50%;
            animation: spin .6s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* --- Result banners --- */
        .result { margin-top: 20px; border-radius: 12px; padding: 18px; display: none; }
        .result.show { display: block; }
        .result.ok { background: rgba(74, 222, 128, .1); border: 1px solid rgba(74, 222, 128, .35); }
        .result.fail { background: rgba(248, 113, 113, .1); border: 1px solid rgba(248, 113, 113, .35); }
        .result h4 { margin: 0 0 6px; font-size: 16px; }
        .result p { margin: 0; color: var(--muted); font-size: 14px; }
        .ai-tags { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; }
        .tag {
            font-size: 12px;
            padding: 5px 11px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: var(--bg-soft);
        }
        .tag.pos { color: var(--green); border-color: rgba(74,222,128,.4); }
        .tag.neg { color: var(--red); border-color: rgba(248,113,113,.4); }
        .tag.neu { color: var(--amber); border-color: rgba(251,191,36,.4); }

        footer {
            border-top: 1px solid var(--border);
            padding: 30px 0;
            color: var(--muted);
            font-size: 14px;
        }
        .footer-inner { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
    </style>
</head>
<body>
    <nav>
        <div class="container nav-inner">
            <a href="#top" class="brand">{{ config('contact.owner_name') }}<span>.</span></a>
            <div class="nav-links">
                <a href="#services">Услуги</a>
                <a href="#contact">Контакты</a>
                <a href="/docs" class="badge mono">API Docs ↗</a>
            </div>
        </div>
    </nav>

    <header class="hero" id="top">
        <div class="container">
            <div class="eyebrow mono">// full-stack developer</div>
            <h1>Разрабатываю <span class="grad">backend и API</span><br>для веба и бизнеса</h1>
            <p class="lead">
                PHP / Laravel, проектирование REST API, интеграция AI-инструментов,
                чистая архитектура и внимание к деталям. Готов обсудить ваш проект.
            </p>
            <div class="cta-row">
                <a href="#contact" class="btn btn-primary">Оставить заявку →</a>
                <a href="/docs" class="btn btn-ghost mono">Посмотреть API</a>
            </div>
            <div class="stats">
                <div class="stat"><div class="num">8+</div><div class="lbl">лет опыта</div></div>
                <div class="stat"><div class="num">50+</div><div class="lbl">проектов</div></div>
                <div class="stat"><div class="num">AI</div><div class="lbl">интеграции</div></div>
            </div>
        </div>
    </header>

    <section id="services">
        <div class="container">
            <div class="section-head">
                <div class="eyebrow mono">// что я делаю</div>
                <h2>Услуги</h2>
            </div>
            <div class="grid">
                <div class="card"><div class="ic">⚙️</div><h3>Backend-разработка</h3><p>Серверная логика на PHP 8 / Laravel, чистая слоистая архитектура, тесты.</p></div>
                <div class="card"><div class="ic">🔌</div><h3>REST API</h3><p>Проектирование и документирование API (OpenAPI/Swagger), валидация, безопасность.</p></div>
                <div class="card"><div class="ic">🤖</div><h3>AI-интеграции</h3><p>Подключение LLM (Anthropic, OpenAI, Groq) в бэкенд с надёжными fallback'ами.</p></div>
                <div class="card"><div class="ic">🛡️</div><h3>Надёжность</h3><p>Обработка ошибок, rate limiting, логирование, мониторинг состояния сервиса.</p></div>
            </div>
        </div>
    </section>

    <section id="contact">
        <div class="container">
            <div class="section-head">
                <div class="eyebrow mono">// свяжитесь со мной</div>
                <h2>Обсудить проект</h2>
            </div>
            <div class="contact-wrap">
                <div class="contact-info">
                    <p>Заполните форму — я получу уведомление, а вам придёт подтверждение на почту.
                    Каждое обращение автоматически анализируется AI, чтобы я отвечал быстрее и точнее.</p>
                    <div class="item"><div class="k mono">EMAIL</div><div class="v">{{ config('contact.owner_email') }}</div></div>
                    <div class="item"><div class="k mono">ОТВЕТ</div><div class="v">обычно в течение дня</div></div>
                </div>

                <form id="contact-form" novalidate>
                    <div class="field" data-field="name">
                        <label>Имя <span class="req">*</span></label>
                        <input type="text" name="name" placeholder="Как к вам обращаться" autocomplete="name">
                        <div class="err"></div>
                    </div>
                    <div class="field" data-field="email">
                        <label>Email <span class="req">*</span></label>
                        <input type="email" name="email" placeholder="you@example.com" autocomplete="email">
                        <div class="err"></div>
                    </div>
                    <div class="field" data-field="phone">
                        <label>Телефон <span class="req">*</span></label>
                        <input type="tel" name="phone" placeholder="+7 900 123-45-67" autocomplete="tel">
                        <div class="err"></div>
                    </div>
                    <div class="field" data-field="comment">
                        <label>Комментарий <span class="req">*</span></label>
                        <textarea name="comment" placeholder="Расскажите о задаче..."></textarea>
                        <div class="err"></div>
                    </div>
                    <button type="submit" class="btn btn-primary" id="submit-btn">Отправить заявку</button>

                    <div class="result" id="result"></div>
                </form>
            </div>
        </div>
    </section>

    <footer>
        <div class="container footer-inner">
            <div>© {{ date('Y') }} {{ config('contact.owner_name') }}. Все права защищены.</div>
            <div class="mono"><a href="/docs" style="color:var(--muted);text-decoration:none;">API v{{ config('app.version', '1.0.0') }}</a></div>
        </div>
    </footer>

    <script>
        const form = document.getElementById('contact-form');
        const btn = document.getElementById('submit-btn');
        const result = document.getElementById('result');

        const FIELDS = ['name', 'email', 'phone', 'comment'];

        function clearErrors() {
            document.querySelectorAll('.field').forEach(f => {
                f.classList.remove('invalid');
                f.querySelector('.err').textContent = '';
            });
            result.classList.remove('show', 'ok', 'fail');
            result.innerHTML = '';
        }

        function setError(field, message) {
            const el = document.querySelector('.field[data-field="' + field + '"]');
            if (!el) return;
            el.classList.add('invalid');
            el.querySelector('.err').textContent = message;
        }

        // Лёгкая клиентская проверка — сервер остаётся источником истины
        function validateClient(data) {
            let ok = true;
            if (data.name.trim().length < 2) { setError('name', 'Укажите имя (мин. 2 символа).'); ok = false; }
            if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(data.email)) { setError('email', 'Некорректный email.'); ok = false; }
            if (!/^\+?[0-9\s\-()]{7,20}$/.test(data.phone)) { setError('phone', 'Некорректный телефон.'); ok = false; }
            if (data.comment.trim().length < 5) { setError('comment', 'Комментарий слишком короткий.'); ok = false; }
            return ok;
        }

        const SENTIMENT = {
            positive: { cls: 'pos', label: '😊 Позитивное' },
            neutral:  { cls: 'neu', label: '😐 Нейтральное' },
            negative: { cls: 'neg', label: '😟 Требует внимания' },
        };
        const CATEGORY = {
            question: 'Вопрос', job_offer: 'Предложение работы', collaboration: 'Сотрудничество',
            feedback: 'Отзыв', complaint: 'Жалоба', spam: 'Спам', other: 'Другое',
        };

        function showSuccess(payload) {
            const ai = payload.data && payload.data.ai;
            let aiHtml = '';
            if (ai) {
                const s = SENTIMENT[ai.sentiment] || { cls: 'neu', label: ai.sentiment };
                const cat = CATEGORY[ai.category] || ai.category;
                aiHtml = '<div class="ai-tags">' +
                    '<span class="tag ' + s.cls + '">' + s.label + '</span>' +
                    '<span class="tag mono">' + cat + '</span>' +
                    '</div>';
            }
            result.className = 'result ok show';
            result.innerHTML = '<h4>✅ Заявка отправлена</h4><p>' +
                (payload.message || 'Спасибо! Я скоро свяжусь с вами.') + '</p>' + aiHtml;
        }

        function showFail(text) {
            result.className = 'result fail show';
            result.innerHTML = '<h4>⚠️ Не удалось отправить</h4><p>' + text + '</p>';
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearErrors();

            const data = {};
            FIELDS.forEach(f => data[f] = form.elements[f].value);

            if (!validateClient(data)) return;

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span> Отправка...';

            try {
                const res = await fetch('/api/contact', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(data),
                });
                const payload = await res.json();

                if (res.status === 201) {
                    showSuccess(payload);
                    form.reset();
                } else if (res.status === 422) {
                    const details = (payload.error && payload.error.details) || {};
                    Object.keys(details).forEach(f => setError(f, details[f][0]));
                    showFail('Проверьте выделенные поля.');
                } else if (res.status === 429) {
                    const sec = payload.error && payload.error.retry_after_seconds;
                    showFail('Слишком много попыток.' + (sec ? ' Повторите через ' + sec + ' сек.' : ' Попробуйте позже.'));
                } else {
                    showFail((payload.error && payload.error.message) || 'Ошибка сервера. Попробуйте позже.');
                }
            } catch (err) {
                showFail('Нет связи с сервером. Проверьте подключение и попробуйте снова.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'Отправить заявку';
            }
        });
    </script>
</body>
</html>
