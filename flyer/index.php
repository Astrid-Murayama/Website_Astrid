<!DOCTYPE html>
<html lang="ja">
<head>
    <!-- 定義済みPHP変数の読み込み -->
    <?php require_once($_SERVER['DOCUMENT_ROOT'] . '/inc/function/global.php'); ?>

    <!-- 全ページ共通の要素を読み込み -->
    <?php require_once($webRoot . '/inc/head/common.php'); ?>

    <script type="module" src="<?= cacheBust("/js/portfolio.js") ?>" defer></script>

</head>
<body>

    <div class="animation-bg">
        <div class="animation-bg-element"></div>
        <div class="animation-bg-element"></div>
        <div class="animation-bg-element"></div>
        <div class="animation-bg-element"></div>
        <div class="animation-bg-element"></div>
        <div class="animation-bg-element"></div>
        <div class="animation-bg-element"></div>
        <div class="animation-bg-element"></div>
        <div class="animation-bg-element"></div>
        <div class="animation-bg-element"></div>
    </div>

    <!-- ヘッダーセクション -->
    <?php include($webRoot . '/inc/header.php'); ?>

    <main>

        <!-- 固定CTA -->
        <?php include($webRoot . '/inc/fixed-cta.php'); ?>

        <section class="portfolio portfolio--flyer horizontal-scroll">
            <div class="portfolio__container">

                <div class="portfolio__head">

                    <div class="portfolio__head-info">
                        <ul>
                            <li>
                                <a href="/web/index.php">Web</a>
                            </li>
                            <li>
                                <a href="/flyer/index.php">FLYER</a>
                            </li>
                            <li>
                                <a href="/banner/index.php">BANNER</a>
                            </li>
                        </ul>
                        <p>FLYER PORTFOLIO</p>
                        <h1>FLYER制作実績</h1>
                    </div>

                    <div class="portfolio__head-arrow">
                        <button class="btn-move" type="button">
                            <span class="arrow-left"></span>
                        </button>
                        <img src="/img/web/astrid_circle.png" alt="" class="rotate-img display-none--tab">
                    </div>

                </div>

                <!-- モーダル風に拡大 -->
                <div class="modal-overlay" style="display: none;">
                    <div class="modal-content">
                        <img id="modal-img" src="" alt="拡大画像">
                        <button class="close-modal"><span>×</span>閉じる</button>
                    </div>
                </div>

                <div class="portfolio__body portfolio__flyer-body">
                    <ul>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_senior-support-v1.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">営業資料</p>
                                <p class="company-name">株式会社クラルスワン</p>
                                <p class="work-info text-indent">高齢者向け生活支援サポートの顧客配布用フライヤーを制作しました。白とブラウンを基調に落ち着いた印象を持たせつつ、料金割引キャンペーンを分かりやすく表現しました。また、安心感を重視したデザインで、サービスの特徴を明確に伝える構成としています。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_demo_bouldering.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">施設内設置チラシ</p>
                                <p class="company-name">株式会社サンプル</p>
                                <p class="work-info text-indent">架空サンプルとして制作したボルダリング体験会の案内フライヤーです。水色の背景で広がる空をイメージし、開放感や爽やかさを表現しました。初めての方でも気軽に参加したくなるような雰囲気を意識し、体験会の詳細が一目で伝わるレイアウトで、楽しさと安心感を両立したデザインに仕上げています。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_summary_cooking.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">新聞折込チラシ</p>
                                <p class="company-name">株式会社クラルスワン</p>
                                <p class="work-info text-indent">料理代行サービスの新聞折込チラシを制作しました。水色を基調とした爽やかな配色に、イラストを背景に取り入れることで、親しみやすく楽しい雰囲気を表現しました。サービスの魅力や利用シーンをわかりやすく伝え、幅広い世代が手に取りやすいデザインとしています。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_about-company.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">会社案内</p>
                                <p class="company-name">株式会社クラルスワン</p>
                                <p class="work-info text-indent">会社案内用のフライヤーを制作しました。概要や基本情報を分かりやすくまとめ、会社の特徴が伝わるよう工夫しています。背景には地域の有名地の画像を採用し、地元に根ざした企業である印象を演出しました。可読性を保ちながら美しさにも配慮し、信頼感と親しみを感じられるデザインに仕上げました。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_cafe.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">ポスティングチラシ</p>
                                <p class="company-name">Cafe Bivouac</p>
                                <p class="work-info text-indent">新規オープンするカフェの宣伝用フライヤーを制作しました。ポスティングで多くの方の目に留まることを意識し、インパクトあるデザインを追求しました。グリッドをあえて飛び出すように画像を配置することで、動きや臨場感を演出し、シンプルながら視線を引きつける構成で製作しました。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_summary_alphaberry.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">会社案内</p>
                                <p class="company-name">株式会社クラルスワン</p>
                                <p class="work-info text-indent">人材派遣サービスの概要を紹介するフライヤーを制作しました。カラフルなデザインを採用し、多彩なサービスバリエーションを視覚的にアピールしました。さらに、これまでの実績をわかりやすく掲載することで、企業としての信頼感をしっかりと訴求しています。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_demo_exhibition.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">ポスター</p>
                                <p class="company-name">株式会社サンプル</p>
                                <p class="work-info text-indent">架空の写真展イベント案内フライヤーを制作しました。画像をメインに構成し、視覚的なインパクトを重視したデザインがを目指しました。テキスト情報は必要最低限にとどめ、展示の世界観を直感的に伝えることを意識し、ビジュアル主体のレイアウトにより、イベントへの期待感を高めました。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_summary_for-docter.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">営業資料</p>
                                <p class="company-name">株式会社クラルスワン</p>
                                <p class="work-info text-indent">医療従事者向けの営業資料フライヤーを制作しました。青を基調とした清潔感のあるデザインで、信頼感を重視。アイコンを用いて実績を分かりやすく紹介し、サービス内容や強みが直感的に伝わる構成としています。専門性の高い情報も整理され、読み手に安心感と納得感を与える仕上げました。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_summary_what-we-do.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">サービス案内</p>
                                <p class="company-name">株式会社チラックス</p>
                                <p class="work-info text-indent">高齢者向け支援サポートサービスの概要資料を制作しました。サービス内容をアイコンで整理し、視覚的に分かりやすく表現することで、高齢者でも直感的に理解できるデザインに仕上げました。落ち着いた配色で安心感を重視しながら、提供サービスの特徴をシンプルに伝える構成としています。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_demo_sweets.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">ポスティングチラシ</p>
                                <p class="company-name">株式会社サンプル</p>
                                <p class="work-info text-indent">スイーツ店の販促用フライヤーを制作しました。ピンクを基調に明るく華やかな印象に仕上げ、写真を多く配置して商品種類の豊富さを直感的に伝えるデザインにしました。見た目の楽しさと情報の分かりやすさを両立させ、来店意欲を引き出す販促ツールとして活用できる構成としています。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_senior-support-v2.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">営業資料</p>
                                <p class="company-name">株式会社クラルスワン</p>
                                <p class="work-info text-indent">高齢者向け生活支援サポートの顧客配布用フライヤーを制作しました。白とブラウンを基調に落ち着いた印象を持たせつつ、料金割引キャンペーンを分かりやすく表現しました。また、安心感を重視したデザインで、サービスの特徴を明確に伝える構成としています。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_for-facility.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">営業資料</p>
                                <p class="company-name">株式会社クラルスワン</p>
                                <p class="work-info text-indent">介護施設向けのフライヤーを制作しました。ヒアリングで把握した施設の悩みに共感する内容を大きく打ち出し、読み手が自身の課題と結びつけやすい構成にしました。また、電話番号を目立たせ、問い合わせにつなげやすいデザインとし、サービス利用へのアクションを促すことを意識しました。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_summary_alphaolive.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">会社案内</p>
                                <p class="company-name">株式会社チラックス</p>
                                <p class="work-info text-indent">新規オープンした介護訪問センターの概要資料フライヤーを制作しました。シンボルであるオリーブを中心に据え、緑を基調とした落ち着きのあるデザインで、安心感と親しみやすさを演出しました。サービス内容や施設の特徴を分かりやすく整理し、初めての利用者にも直感的に伝わる構成としています。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_credit.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">告知チラシ</p>
                                <p class="company-name">株式会社クラルスワン</p>
                                <p class="work-info text-indent">サービスの支払い方法の変更を告知するフライヤーを制作しました。複数の支払い手段をアイコンで整理し、ひと目で理解できるよう工夫しました。情報を端的に伝える構成と、白を基調としたシンプルなデザインで、幅広い年代の方が安心して利用できるよう配慮しました。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_summary_for-general.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">営業資料</p>
                                <p class="company-name">株式会社クラルスワン</p>
                                <p class="work-info text-indent">家政婦サービスを紹介するチラシを制作しました。幅広いサービス内容を一目で理解できるよう、多くの画像をレイアウトし、利用シーンの多様さを視覚的に訴求しています。写真と組み合わせることで直感的に情報が伝わる構成にし、親しみやすさと信頼感を両立させたデザインに仕上げました。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_summary_housemaid.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">サービス案内</p>
                                <p class="company-name">株式会社クラルスワン</p>
                                <p class="work-info text-indent">家政婦サービスの紹介チラシを制作しました。ランディングページとあわせて展開することで、紙媒体とWebを連動させた統一感のある訴求を実現しました。サイト内の情報をわかりやすく要約し、サービス内容や特徴が一目で伝わる構成としました。</p>
                            </div>
                        </li>
                        <li class="portfolio-inner">
                            <div class="portfolio-img">
                                <img src="/img/flyer/flyer_demo_seminar.webp" alt="">
                                <p class="txt-hide">拡大する</p>
                            </div>
                            <div class="info-box">
                                <p class="category">ポスター</p>
                                <p class="company-name">株式会社サンプル</p>
                                <p class="work-info text-indent">セミナー告知用の架空ポスターデザインを制作しました。4色のカラフルな配色を活かし、楽しげで親しみやすい雰囲気を演出しました。日時やテーマがひと目で分かるようレイアウトを工夫し、情報性と視認性を両立させています。明るく活気のある印象を持たせ、参加意欲を高める構成としました。</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="portfolio__scrollbar display-none--tab">
                    <p>SCROLL</p>
                    <span></span>
                </div>


            </div>


        </section>
        <!-- モーダルウィンドウ -->
        <?php include($webRoot . '/inc/modal.php'); ?>

    </main>
    <!-- フライヤー拡大に関する命令。webとbannerで使用しないため直書き -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
        const modalOverlay = document.querySelector(".modal-overlay");
        const modalImg = document.getElementById("modal-img");
        const closeModalBtn = document.querySelector(".close-modal");

        // ポートフォリオ画像をクリックした時の処理
        const portfolioItems = document.querySelectorAll(".portfolio-inner");

        portfolioItems.forEach((item) => {
            item.addEventListener("click", function () {
            const imgSrc = item.querySelector("img").src; // クリックされた画像のsrcを取得
            modalImg.src = imgSrc; // モーダル内の画像を更新
            modalOverlay.style.display = "flex"; // モーダルを表示
            });
        });

        // モーダルを閉じる処理
        closeModalBtn.addEventListener("click", function () {
            modalOverlay.style.display = "none"; // モーダルを非表示
        });

        // モーダル外をクリックしても閉じる
        modalOverlay.addEventListener("click", function (event) {
            if (event.target === modalOverlay) {
            modalOverlay.style.display = "none"; // モーダルを非表示
            }
        });
        });
    </script>
</body>
