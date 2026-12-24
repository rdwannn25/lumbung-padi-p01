<div id="el-loader" aria-label="Memuat e-Leuit">
    <style>
        #el-loader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
            background: #FEFCE8;
            transition: opacity 0.45s ease;
        }
        #el-loader.is-hidden {
            opacity: 0;
            pointer-events: none;
        }
        .el-loader-badge {
            width: 74px;
            height: 74px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #15803D 0%, #78350F 100%);
            box-shadow: 0 18px 36px -14px rgba(62, 26, 7, 0.35);
            animation: elPulse 1.35s ease-in-out infinite;
        }
        .el-loader-title {
            margin: 0;
            font-family: "Fraunces", "Plus Jakarta Sans", Georgia, serif;
            font-size: 24px;
            font-weight: 700;
            color: #250F04;
            line-height: 1.1;
            text-align: center;
        }
        .el-loader-sub {
            margin: 4px 0 0;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #15803D;
            text-align: center;
        }
        .el-loader-track {
            width: 152px;
            height: 5px;
            border-radius: 999px;
            background: #F5E6D3;
            overflow: hidden;
        }
        .el-loader-bar {
            width: 48%;
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #15803D, #EAB308, #78350F);
            animation: elSlide 1.1s ease-in-out infinite;
        }
        @keyframes elPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.06); opacity: 0.85; }
        }
        @keyframes elSlide {
            0% { transform: translateX(-110%); }
            100% { transform: translateX(220%); }
        }
        @media (prefers-reduced-motion: reduce) {
            .el-loader-badge, .el-loader-bar { animation: none; }
        }
        @media print {
            #el-loader { display: none !important; }
        }
    </style>

    <div class="el-loader-badge">
        <svg width="42" height="42" viewBox="0 0 48 48" fill="none" aria-hidden="true">
            <path d="M24 6L8 20H13L16 38H32L35 20H40L24 6Z" stroke="#FDE047" stroke-width="2.6" stroke-linejoin="round"/>
            <path d="M19 38V28C19 25.2386 21.2386 23 24 23C26.7614 23 29 25.2386 29 28V38" stroke="#FEFCE8" stroke-width="2.6"/>
            <path d="M11 41H37" stroke="#FDE047" stroke-width="2.6" stroke-linecap="round"/>
        </svg>
    </div>
    <div>
        <p class="el-loader-title">e-Leuit</p>
        <p class="el-loader-sub">Lumbung Padi Desa</p>
    </div>
    <div class="el-loader-track"><div class="el-loader-bar"></div></div>
</div>

<script>
    (function () {
        var el = document.getElementById('el-loader');
        if (!el) return;
        function hide() {
            if (el.dataset.done === '1') return;
            el.dataset.done = '1';
            el.classList.add('is-hidden');
            setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 480);
        }
        if (document.readyState === 'complete') {
            setTimeout(hide, 180);
        } else {
            window.addEventListener('load', function () { setTimeout(hide, 180); });
        }
        setTimeout(hide, 1600);
    })();
</script>
