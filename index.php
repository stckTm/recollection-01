{block:NotLoadItemsPage}

<!DOCTYPE html>

<head>
    <meta charset="utf-8">
    <meta name="copyright" content="BASE">
    <meta name="viewport"
        content="viewport-fit=cover, width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{PageTitle}</title>
    <!-- 必須 FaviconTag -->
    <!-- ブラウザのファビコンおよびスマートフォンのホームアイコン用画像として適用されるようにlinkタグが出力されます。 -->
    {FaviconTag}
    {CanonicalTag}
    <style>
        body,
        div,
        dl,
        dt,
        dd,
        ul,
        ol,
        li,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        object,
        iframe,
        pre,
        code,
        p,
        blockquote,
        form,
        fieldset,
        legend,
        table,
        th,
        td,
        caption,
        tbody,
        tfoot,
        thead,
        article,
        aside,
        figure,
        footer,
        header,
        hgroup,
        menu,
        nav,
        section,
        audio,
        video,
        canvas {
            margin: 0;
            padding: 0;
        }

        article,
        aside,
        figure,
        figcaption,
        footer,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        header,
        hgroup,
        menu,
        nav,
        section {
            display: block;
        }

        html,
        body {
            height: 100%;
            width: 100%;
        }

        a {
            color: #000;
            -webkit-font-smoothing: antialiased;
            -webkit-transition-duration: 0.3s;
            -moz-transition-duration: 0.3s;
            -o-transition-duration: 0.3s;
            transition-duration: 0.3s;
        }

        a:link,
        a:visited {
            text-decoration: none;
        }

        a:hover,
        a:active {
            text-decoration: none;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-size: 100%;
        }

        li {
            list-style: none;
        }

        fieldset {
            border: none;
        }

        input,
        textarea,
        select,
        label {
            font-family: inherit;
            font-size: 100%;
            margin-bottom: 0;
            margin-top: 0;
            padding-bottom: 0;
            padding-top: 0;
            vertical-align: middle;
        }

        textarea {
            overflow: auto;
        }

        legend {
            display: none;
        }

        img {
            border: none;
            vertical-align: top;
        }

        object {
            outline: none;
            vertical-align: middle;
        }

        em,
        strong {
            font-style: normal;
            font-weight: bold;
        }

        small {
            font-size: 100%;
        }

        abbr,
        acronym {
            border: none;
            font-variant: normal;
        }

        .boxRight {
            float: right !important;
        }

        ///.Special_Elite {
        ///    font-family: 'Special Elite', cursive;
        ///}

        #membership{
            margin:0 auto;
            width: 90% !important;
            padding-top: 100px !important;
        }

        #i18 {
            position: fixed;
            right: 2px;
            top: 60px;
            z-index: 9999;
            float: none;
        }


        #i18 .lang {
            float: left;
            margin: 0 4px 0 0;
            position: relative;
        }

        #i18 .lang:before {
            background: url("https://thebase.in/img/shop/arrow.gif") no-repeat;
            background-size: 10px 7px;
            content: "";
            height: 7px;
            position: absolute;
            right: 13px;
            top: 12px;
            width: 10px;
        }

        #i18 .currency {
            float: left;
            position: relative;
        }

        #i18 .currency:before {
            background: url("https://thebase.in/img/shop/arrow.gif") no-repeat;
            background-size: 10px 7px;
            content: "";
            height: 7px;
            position: absolute;
            right: 13px;
            top: 12px;
            width: 10px;
        }

        #i18 select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-color: #fff;
            border: 1px solid #ccc;
            -webkit-border-radius: 2px;
            -moz-border-radius: 2px;
            border-radius: 2px;
            color: #000;
            cursor: pointer;
            font-family: inherit;
            font-size: 11px;
            line-height: 18px;
            min-width: inherit;
            padding: 5px 25px 5px 10px;
            vertical-align: middle;
        }

        #privacy,
        #law {
            background-color: #fff;
            box-sizing: border-box;
            font-family: Arial, Helvetica, "Hiragino Kaku Gothic ProN",
                "ヒラギノ角ゴ Pro W3", "Meiryo", sans-serif;
            font-size: 13px;
            line-height: 1.6em;
            margin: 0 auto;
            padding: 30px 40px 40px;
            text-align: left;
            width: 960px;
        }

        #privacy h2,
        #law h2 {
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0 0;
            padding: 0 0 20px;
        }

        #privacy h3,
        #privacy dt {
            font-weight: bold;
            margin: 15px 0 8px;
        }

        #privacy .privacy_intro {
            margin: 0 0 20px;
        }

        #law h3 {
            font-weight: bold;
            margin: 20px 0 5px;
        }

        #law .law_attention {
            padding: 10px;
            margin-top: 12px;
            line-height: 1.5;
            background-color: #f8f9fa;
        }

        @media(min-width: 769px) {
            #law .law_attention {
                padding: 16px;
                margin-top: 16px;
                line-height: 1.6;
            }
        }

        #law .atobaraiTerm {
            margin: 20px 0;
        }

        #law .atobaraiTerm .atobaraiTerm__title {
            margin-bottom: 8px;
        }

        #law .atobaraiTerm .atobaraiTerm__body {
            padding-left: 20px;
        }

        #law .atobaraiTerm p {
            font-size: 100%;
            line-height: 1.5;
            margin: 0 0 10px;
        }

        .itemCb #cboxPrevious {
            background: url("https://thebase.in/i/controls.png") no-repeat 0 0;
            bottom: 0;
            height: 20px;
            left: 0;
            overflow: visible;
            text-indent: -9999px;
            width: 20px;
        }

        .itemCb #cboxNext {
            background: url("https://thebase.in/i/controls.png") no-repeat -22px 0;
            bottom: 0;
            height: 20px;
            left: 30px !important;
            overflow: visible;
            text-indent: -9999px;
            width: 20px;
        }

        .itemCb #cboxClose {
            background: url("https://thebase.in/i/controls.png") no-repeat -52px 0;
            height: 20px;
            overflow: visible;
            text-indent: -9999px;
            width: 20px;
        }

        .itemCb #cboxContent button {
            border: none;
        }

        .itemCb:focus {
            outline: none;
        }

        a.cboxElement:focus {
            outline: none;
        }

        .clearfix {
            zoom: 1;
        }

        .clearfix:after {
            clear: both;
            content: "";
            display: block;
        }

        .show {
            display: block !important;
        }

        .hide {
            display: none !important;
        }

        .overlayBackground {
            background-color: rgba(0, 0, 0, 0.5);
            cursor: pointer;
            display: none;
            height: 100%;
            left: 0;
            overflow: hidden;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 9999;
        }


        /* 全体 */
        @media(min-width: 769px) {
            .container {
                padding: 0 0 0 90px;
            }
        }

        /* ヘッダー 右上ボタン */
        #baseMenu {
            box-sizing: border-box;
            position: fixed;
            right: 15px;
            top: calc(var(--information-banner-height, 0px) + 8px);
            z-index: 2002;
        }

        @media(min-width: 769px) {
            #baseMenu {
                right: 40px;
                top: 15px;
            }
        }

        #baseMenu>ul>li {
            float: left;
            list-style: none;
        }

        #baseMenu>ul>li.base {
            margin: 0 5px 0 0;
        }

        @media(min-width: 769px) {
            #baseMenu>ul>li.base {
                margin: 0 10px 0 0;
            }
        }

        #baseMenu>ul>li a {
            cursor: pointer;
            display: block;
            -webkit-font-smoothing: antialiased;
            padding: 10px 5px;
            text-decoration: none;
            -webkit-transition-duration: 0.2s;
            -moz-transition-duration: 0.2s;
            -o-transition-duration: 0.2s;
            transition-duration: 0.2s;
        }

        #baseMenu>ul>li a:hover {
            opacity: 0.7;
        }

        #baseMenu>ul>li a img {
            width: 20px;
            height: 20px;
        }

        @media(min-width: 769px) {
            #baseMenu>ul>li a img {
                width: 25px;
                height: 25px;
            }
        }



        /* ヘッダー メニューボタン */
        button.menu_button {
            width: 30px;
            height: 30px;
            padding: 0;
            border: none;
            background: none;
            position: fixed;
            left: 15px;
            top: 15px;
            z-index: 2000;
            cursor: pointer;
        }

        @media(min-width: 769px) {
            button.menu_button {
                left: 40px;
                top: 20px;
            }
        }

        button.menu_button span {
            width: 70%;
            height: 1px;
            margin: 0 auto;
            background-color: #1a1a1a;
            display: block;
            position: relative;
            transform: scaleX(1);
            transform-origin: left;
            transition: all .5s;
        }

        .menu_container.open_menu button.menu_button span {
            transform: scaleX(0);
        }

        button.menu_button::before,
        button.menu_button::after {
            content: "";
            width: 70%;
            height: 1px;
            background-color: #1a1a1a;
            position: absolute;
            left: 50%;
            top: 50%;
            transition: all .5s;
        }

        button.menu_button::before {
            transform: translate(-50%, calc(-50% - 7px)) rotate(0);
        }

        button.menu_button::after {
            transform: translate(-50%, calc(-50% + 7px)) rotate(0);
        }

        .menu_container.open_menu button.menu_button::before {
            transform: translate(-50%, -50%) rotate(145deg);
        }

        .menu_container.open_menu button.menu_button::after {
            transform: translate(-50%, -50%) rotate(-145deg);
        }


        /* ヘッダー メニュー */
        nav.menu_nav {
            height: 100vh;
            padding: 120px 50px 0 22px;
            background-color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transform: translate(-100%, 0);
            transition: all .5s;
        }

        @media(min-width: 769px) {
            nav.menu_nav {
                width: 150px;
                padding: 150px 30px 0 44px;
                background-color: transparent;
                transform: translate(0, 0);
            }
        }

        .menu_container.open_menu nav.menu_nav {
            transform: translate(0, 0);
        }

        nav.menu_nav .nav_box {
            margin: 0 0 50px;
        }

        .menu_ul {
            padding-bottom: 50px;
        }

        .item-search {
            padding: 2px;
            height: 30px;
            display: flex;
            background-color: rgba(177, 177, 177, 0.3);
            border-radius: 7px;
            vertical-align: middle;
        }

        .item-search input {
            border: none;
            background-color: transparent;
        }

        .item-search button {
            padding: 4px;
            height: 28px;
            width: 28px;
            border: none;
            background-color: transparent;
        }

        @media(min-width: 769px) {
            nav.menu_nav .nav_box.menu_box {
                width: 85%;
                height: 100%;
                padding: 130px 0 0 44px;
                background-color: #fff;
                position: absolute;
                top: 0;
                left: 0;
                transform: translate(-100%, 0);
                transition: all .5s;
            }
        }

        @media(min-width: 769px) {
            .menu_container.open_menu nav.menu_nav .nav_box.menu_box {
                transform: translate(0, 0);
            }
        }

        nav.menu_nav .nav_box span.title {
            color: #1A1A1A;
            font-size: 10px;
            ///font-family: 'Special Elite', cursive;
            letter-spacing: 0.15em;
            margin: 0 0 2.4em;
            display: block;
            position: relative;
        }

        @media(min-width: 769px) {
            nav.menu_nav .nav_box span.title {
                font-size: 12px;
                padding: 0 2em 0 0;
            }

            nav.menu_nav .nav_box span.title#category_button {
                cursor: pointer;
            }

            nav.menu_nav .nav_box span.title.top_category--title#category_button {
                cursor: inherit;
                pointer-events: none;
            }
        }

        @media(min-width: 769px) {
            nav.menu_nav .nav_box.category_box span.title::after {
                content: "";
                width: 12px;
                height: 6px;
                background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63d49ddb03f62/menu_arrow.png);
                background-size: contain;
                background-repeat: no-repeat;
                position: absolute;
                right: 0;
                top: 50%;
                transform: translate(0, -80%);
            }
        }

        @media(min-width: 769px) {
            nav.menu_nav .nav_box.menu_box span.title {
                display: none;
            }
        }

        nav.menu_nav .nav_box span.title .border {
            width: 32px;
            height: 1px;
            position: absolute;
            left: 0;
            bottom: -5px;
        }

        @media(min-width: 769px) {
            nav.menu_nav .nav_box span.title .border {
                width: 40px;
                overflow: hidden;
            }
        }

        nav.menu_nav .nav_box span.title .border::before {
            content: "";
            width: 100%;
            height: 100%;
            background-color: #1A1A1A;
            position: absolute;
            left: 0;
            top: 0;
        }

        @media(min-width: 769px) {
            nav.menu_nav .nav_box span.title .border::before {
                transform: translate(-100%, 0);
                animation: menu_border 1s cubic-bezier(.79, .17, .15, .96) infinite;
            }
        }

        @keyframes menu_border {
            0% {
                transform: translate(-100%, 0);
            }

            100% {
                transform: translate(100%, 0);
            }
        }

        @media(min-width: 769px) {
            nav.menu_nav .nav_box.category_box ul.category_ul {
                transform: translate(0, -30px);
                opacity: 0;
                pointer-events: none;
                transition: all .5s;
            }

            nav.menu_nav .nav_box.category_box ul.category_ul.menu_scroll--show {
                transform: translate(0, 0);
                opacity: 1;
                pointer-events: inherit;
            }

            nav.menu_nav .nav_box.category_box ul.category_ul.menu_show {
                transform: translate(0, 0);
                opacity: 1;
                pointer-events: inherit;
            }
        }

        @media(min-width: 769px) {
            nav.menu_nav .nav_box.menu_box ul.menu_ul li {
                margin: 0 0 10px;
            }
        }



        li.appsItemCategoryTag_child a {
            color: #1A1A1A;
            font-size: 12px;
            ///font-family: 'Special Elite', cursive;
            letter-spacing: 0.1em;
            padding: 0.4em 0;
            display: inline-block;
            position: relative;
        }

        @media(min-width: 769px) {
            li.appsItemCategoryTag_child a::before {
                content: "";
                width: 100%;
                height: 1px;
                background-color: #1A1A1A;
                position: absolute;
                left: 0;
                top: 65%;
                transform: translate(0, -50%) scaleX(0);
                transform-origin: right;
                transition:
                    transform .4s,
                    transform-origin 0s;
            }

            li.appsItemCategoryTag_child a:hover::before {
                transform: translate(0, -50%) scaleX(1);
                transform-origin: left;
            }
        }

        nav.menu_nav .nav_box ul.menu_ul li a {
            color: #1A1A1A;
            font-size: 12px;
            ///font-family: 'Special Elite', cursive;
            letter-spacing: 0.1em;
            padding: 0.4em 0;
            display: inline-block;
            position: relative;
        }

        @media(min-width: 769px) {
            nav.menu_nav .nav_box ul.menu_ul li a:not(.img)::before {
                content: "";
                width: 100%;
                height: 1px;
                background-color: #1A1A1A;
                position: absolute;
                left: 0;
                top: 65%;
                transform: translate(0, -50%) scaleX(0);
                transform-origin: right;
                transition:
                    transform .4s,
                    transform-origin 0s;
            }

            nav.menu_nav .nav_box ul.menu_ul li a:not(.img):hover::before {
                transform: translate(0, -50%) scaleX(1);
                transform-origin: left;
            }
        }

        nav.menu_nav .nav_box ul.menu_ul li a img {
            width: 20px;
            margin: 15px 0 0;
        }

        nav.menu_nav .nav_box ul.menu_ul li a:hover>img {
            opacity: 0.7;
        }

        @media(min-width: 769px) {
            nav.menu_nav .nav_box ul.menu_ul li a img {
                margin: 25px 0 0;
            }
        }


        /* TOPページ */
        /* ヘッダー */
        body.shop #mainHeader.top_header {
            height: 100vh;
            position: relative;
        }

        @media(min-width: 769px) {
            body.shop #mainHeader.top_header {
                max-height: 800px;
            }
        }

        body.shop #mainHeader #shopHeader {
            width: 100%;
            height: 60px;
            background-color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            position: fixed;
            top: 0;
            z-index: 999;
        }

        @media(min-width: 769px) {
            body.shop #mainHeader #shopHeader {
                height: 70px;
                width: 100vw;
                left: 0;
            }

            body.shop #mainHeader.top_header #shopHeader {
                width: 100%;
                height: auto;
                background-color: transparent;
                position: absolute;
                left: auto;
                top: 50%;
                transform: translate(0, -50%);
            }
        }

        body.shop #shopHeader h1 {
            width: 125px;
            margin: 0 auto;
        }

        @media(min-width: 769px) {
            body.shop #shopHeader h1 {
                width: 175px;
            }

            body.shop #mainHeader.top_header #shopHeader h1 {
                opacity: 0;
            }
        }

        body.shop #shopHeader h1 a {
            line-height: 1;
            display: inline-block;
        }

        body.shop #shopHeader h1 img {
            max-width: 960px;
            width: 100%;
        }

        body.shop #shopHeader h1 img {
            vertical-align: top;
        }

        .top_firstview {
            height: calc(100vh - 60px);
            transform: translate(0, 60px);
            opacity: 0;
            transition: all .3s .7s;
        }

        .loaded .top_firstview {
            opacity: 1;
        }

        @media(min-width: 769px) {
            .top_firstview {
                height: 100%;
                transform: none;
                display: grid;
                grid-template-columns: 1fr 1fr;
            }
        }

        .top_firstview--box {
            height: 50%;
            overflow: hidden;
            position: relative;
        }

        @media(min-width: 769px) {
            .top_firstview--box {
                height: 100%;
            }
        }

        .top_firstview--img {
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            position: absolute;
        }

        .top_firstview--img p.logo {
            display: none;
        }

        .top_firstview--img p.logo img {
            width: 100%;
        }

        @media(min-width: 769px) {
            .top_firstview--img p.logo {
                width: 175px;
                display: block;
                position: absolute;
                top: 50%;
            }

            .top_firstview--img01 p.logo,
            .top_firstview--img03 p.logo,
            .top_firstview--img05 p.logo,
            .top_firstview--img07 p.logo {
                right: 0;
                transform: translate(50%, -50%);
            }

            .top_firstview--img02 p.logo,
            .top_firstview--img04 p.logo,
            .top_firstview--img06 p.logo,
            .top_firstview--img08 p.logo {
                left: 0;
                transform: translate(-50%, -50%);
            }
        }

        .top_firstview--img01 .box,
        .top_firstview--img02 .box {
            width: 100%;
            height: calc(100vh - 60px);
            background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63c80542b168e/top_header_sp.jpg);
            background-size: cover;
            background-position: 50% 75%;
            position: relative;
        }

        @media(min-width: 769px) {

            .top_firstview--img01 .box,
            .top_firstview--img02 .box {
                width: calc(100vw - 90px);
                height: 100%;
                background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63d28898d8dab/top_header_pc.jpg);
                background-position: 60% 50%;
            }
        }

        .top_firstview--img02 .box {
            transform: translate(0, -50%);
        }

        @media(min-width: 769px) {
            .top_firstview--img02 .box {
                transform: translate(-50%, 0);
            }
        }


        .top_firstview--img03 {
            background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63cc0e5570275/firstview03.jpg);
        }

        @media(min-width: 769px) {
            .top_firstview--img03 {
                background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63d4b82a33fd4/firstview03_pc.jpg);
            }
        }

        .top_firstview--img04 {
            background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63cc0e5de8028/firstview04.jpg);
        }

        @media(min-width: 769px) {
            .top_firstview--img04 {
                background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63d4b8371e68e/firstview04_pc.jpg);
            }
        }

        .top_firstview--img05 {
            background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63cc98023215d/firstview05.jpg);
        }

        @media(min-width: 769px) {
            .top_firstview--img05 {
                background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63d4b841f3f77/firstview05_pc.jpg);
            }
        }

        .top_firstview--img06 {
            background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63cc980cb6d19/firstview06.jpg);
        }

        @media(min-width: 769px) {
            .top_firstview--img06 {
                background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63d4b947f12e5/firstview06_pc.jpg);
            }
        }

        .top_firstview--img07 {
            background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63cc9817dcde9/firstview07.jpg);
        }

        @media(min-width: 769px) {
            .top_firstview--img07 {
                background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63d4b95399a9c/firstview07_pc.jpg);
            }
        }

        .top_firstview--img08 {
            background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63cc9820ea4ac/firstview08.jpg);
        }

        @media(min-width: 769px) {
            .top_firstview--img08 {
                background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63d4b95ce8af3/firstview08_pc.jpg);
            }
        }

        .top_header--bird {
            width: 270px;
            position: absolute;
            left: 6%;
            top: 24%;
            transform: rotate(-10deg);
        }

        @media(min-width: 769px) {
            .top_header--bird {
                width: 550px;
                left: 50%;
                top: -7%;
                transform: rotate(0deg) translate(-68%, 0);
            }
        }

        .top_header--bird img {
            width: 100%;
        }

        .top_header--text {
            width: 185px;
            position: absolute;
            right: 0;
            bottom: 7%;
            transform: translate(-5%, 0);
        }

        @media(min-width: 769px) {
            .top_header--text {
                bottom: 0;
            }
        }

        .top_header--text img {
            width: 100%;
            object-fit: contain;
        }

        .swiper-pagination {
            display: none;
        }

        @media(min-width: 769px) {
            .swiper-pagination {
                display: block;
            }
        }

        .swiper-pagination.swiper-pagination01.swiper-pagination-bullets {
            width: max-content;
            left: 50px;
            bottom: 30px;
        }

        .swiper-pagination.swiper-pagination01.swiper-pagination-bullets span.swiper-pagination-bullet {
            background-color: #fff;
            opacity: 0.8;
            margin: 0 7px;
        }

        .swiper-pagination.swiper-pagination01.swiper-pagination-bullets span.swiper-pagination-bullet.swiper-pagination-bullet-active {
            background-color: #1A1A1A;
        }

        .swiper-pagination.swiper-pagination02 {
            color: #fff;
            width: max-content;
            left: -55px;
            bottom: 30px;
            display: grid;
        }

        .swiper-pagination.swiper-pagination02::before {
            content: "";
            width: 50%;
            height: 1px;
            background-color: #1A1A1A;
            position: absolute;
            left: 50%;
            top: 40%;
            transform: translate(-50%, -50%);
        }

        .swiper-pagination.swiper-pagination02 span {
            color: #231815;
        }

        .swiper-pagination-bullet {
            transition-delay: .5s;
        }


        /* TOPページ */
        /* アイテムリスト */
        section#mainContent.itemList {
            width: 90%;
            padding: 50px 0 0;
            margin: 0 auto 20px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media(min-width: 769px) {
            body#shopTopPage .itemList {
                width: 95%;
                max-width: 987px;
            }

            section#mainContent.itemList {

                grid-template-columns: 1fr 1fr 1fr;
                gap: 40px;
            }
        }



        .top_item a:hover {
            opacity: 0.7;
        }

        .top_item .itemImg {
            margin: 0 0 20px;
            position: relative;
        }

        .soldout_cover {
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
        }

        .soldout_cover p {
            font-size: 14px;
            font-weight: bold;
        }

        .itemImgSlide {
            margin: 0 0 10px;
        }

        @media(min-width: 769px) {
            .itemImgSlide {
                margin: 0 0 20px;
            }
        }

        */ .itemImg a {
            display: block;
        }

        img.top_item--img {
            width: 100%;
            object-fit: contain;
            aspect-ratio: 1;
        }

        .itemTitle h2 {
            color: #1A1A1A;
            font-size: 10px;
            ///letter-spacing: 0.1em;
            margin: 0 0 0.5em;
        }

        @media(min-width: 769px) {
            .itemTitle h2 {
                font-size: 13px;
                letter-spacing: 0.1em;
                margin: 0 0 0.6em;
            }
        }

        li.itemPrice {
            color: #666;
            font-size: 10px;
            letter-spacing: 0.1em;
        }

        @media(min-width: 769px) {
            li.itemPrice {
                font-size: 13px;
            }
        }

        button.more_button {
            width: 230px;
            height: 40px;
            padding: 0;
            margin: 0 auto;
            border: none;
            background-color: #1A1A1A;
            clip-path:
                polygon(0 0,
                    calc(100% - 10px) 0,
                    100% 10px,
                    100% 100%,
                    10px 100%,
                    0 calc(100% - 10px));
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
        }

        @media(min-width: 769px) {
            button.more_button {
                width: 285px;
                height: 45px;
            }
        }

        button.more_button.all_item--show {
            opacity: 0.5;
            cursor: auto;
        }

        button.more_button span {
            color: #1A1A1A;
            font-size: 10px;
            ///font-family: 'Special Elite', cursive;
            letter-spacing: 0.2em;
            width: calc(100% - 2px);
            height: calc(100% - 2px);
            background-color: #fff;
            clip-path:
                polygon(0 0,
                    calc(100% - 10px) 0,
                    100% 10px,
                    100% 100%,
                    10px 100%,
                    0 calc(100% - 10px));
            display: flex;
            justify-content: center;
            align-items: center;
            transition: all .4s;
        }

        button.more_button:hover>span {
            color: #fff;
            background-color: #000000;
        }

        button.more_button.all_item--show:hover>span {
            color: #1A1A1A;
            background-color: #fff;
        }


        /* 下層ページ カテゴリーページ */
        .page_category--header {
            padding: 70px 0 0;
            margin: 0 0 10px;
        }

        @media(min-width: 769px) {
            .page_category--header {
                padding: 120px 0 0;
            }
        }

        ul.breadcrumb {
            display: flex;
            width: 90%;
            margin: 0 auto;
            gap: 0 40px;
        }

        @media(min-width: 769px) {
            ul.breadcrumb {
                width: 100vw;
                justify-content: center;
                transform: translate(-90px, 0);
            }
        }

        ul.breadcrumb li {
            font-size: 10px;
            ///font-family: 'Special Elite', cursive;
            letter-spacing: 0.1em;
            position: relative;
        }

        @media(min-width: 769px) {
            ul.breadcrumb li {
                font-size: 11px;
            }
        }

        ul.breadcrumb li a:hover {
            opacity: 0.7;
        }

        ul.breadcrumb li:first-of-type::before {
            content: "";
            width: 10px;
            height: 5px;
            background-image: url(https://basefile.akamaized.net/recollevin-base-shop/63d49ddb03f62/menu_arrow.png);
            background-size: contain;
            background-repeat: no-repeat;
            position: absolute;
            right: 0;
            top: 50%;
            transform: translate(calc(100% + 12px), -50%)rotate(-90deg);
            transform-origin: top;
        }

        .page_category {
            width: 90%;
            margin: 0 auto;
        }

        @media(min-width: 769px) {
            .page_category {
                width: 95%;
                max-width: 987px;

            }
        }

        h2.page_category--title {
            font-size: 18px;
            ///font-family: 'Special Elite', cursive;
            font-weight: 500;
            letter-spacing: 0.05em;
        }

        @media(min-width: 769px) {
            h2.page_category--title {
                font-size: 30px;
                width: max-content;
                transform: rotate(90deg) translate(70px, 100%);
                transform-origin: left top;
            }
        }

        section#mainContent.itemList.page_category--content {
            padding: 25px 0 0;
        }

        p.no_item--message {
            margin: 50px 0 0;
        }

        @media(min-width: 769px) {
            p.no_item--message {
                width: 100vw;
                min-height: 200px;
                margin: 25px 0 0;
                transform: translate(-90px, 0);
            }
        }


        /* 下層ページ 商品詳細ページ */
        body#shopDetailPage #mainContent {
            width: 90%;
            padding: 100px 0 0;
            margin: 0 auto 50px;
            background-color: #fff;
        }

        @media(min-width: 769px) {
            body#shopDetailPage #mainContent {
                width: 95%;
                max-width: 830px;
                padding: 140px 0 0;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 0 50px;
            }
        }

        @media(min-width: 769px) {
            body#shopDetailPage #mainContent header {
                grid-column: span 2;
                order: 1;
            }
        }

        body#shopDetailPage header h1.itemTitle {
            color: #3c3c3c;
            font-size: 14px;
            font-weight: bold;
            ///font-family: 'Special Elite', cursive;
            margin-bottom: 32px;
        }

        @media(min-width: 769px) {
            body#shopDetailPage header h1.itemTitle {
                font-size: 27px;
                margin-bottom: 55px;
            }
        }

        body#shopDetailPage #mainContent .item {
            margin: 0 0 20px;
        }

        @media(min-width: 769px) {
            body#shopDetailPage #mainContent .item {
                padding: 0 0 10px;
                border-bottom: dotted 1px #000;
                position: relative;
                order: 2;
            }
        }

        @media(min-width: 769px) {
            body#shopDetailPage .itemImgSlide {
                margin: 0 0 25px;
            }
        }

        body#shopDetailPage #slideImg .imgBox img {
            width: 100%;
            object-fit: contain;
            aspect-ratio: 1;
        }

        body#shopDetailPage #slideImg .imgBox img.label_image {
            width: auto;
        }

        body#shopDetailPage #slideImgPager .mCSB_inside>.mCSB_container {
            margin: 0;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 5px;
        }

        @media(min-width: 769px) {
            body#shopDetailPage #slideImgPager .mCSB_inside>.mCSB_container {
                grid-template-columns: repeat(6, 1fr);
                gap: 10px;
            }
        }

        #mCSB_1_scrollbar_vertical {
            display: none !important;
        }

        body#shopDetailPage #slideImgPager .smallImgBox img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            aspect-ratio: 1;
        }

        @media(min-width: 769px) {
            body#shopDetailPage .itemDescription {
                padding: 0 0 15px;
                border-bottom: dotted 1px #000;
                grid-column: span 2;
                order: 4;
            }
        }

        body#shopDetailPage #mainContent .purchase {
            border-bottom: dotted 1px #000;
            border-top: dotted 1px #000;
            box-sizing: border-box;
        }

        @media(min-width: 769px) {
            body#shopDetailPage #mainContent .purchase {
                border-bottom: none;
                order: 3;
            }
        }

        .related_items {
            padding: 20px 0;
        }

        @media(min-width: 769px) {
            .related_items {
                grid-column: span 2;
                order: 5;
            }
        }

        .related_items h2 {
            font-size: 14px;
            margin: 0 0 1.5em;
        }

        ul.related_items--ul {
            display: grid;
            gap: 20px 0;
        }

        @media(min-width: 769px) {
            ul.related_items--ul {
                grid-template-columns: 1fr 1fr 1fr;
                gap: 0 30px;
            }
        }

        li.related_items--li {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 0 15px;
        }

        @media(min-width: 769px) {
            li.related_items--li {
                grid-template-columns: auto;
            }
        }

        li.related_items--li a:hover {
            opacity: 0.7;
        }

        li.related_items--li a img {
            width: 100%;
            object-fit: cover;
            aspect-ratio: 1;
        }

        li.related_items--li a span {
            font-size: 12px;
            display: block;
        }

        li.related_items--li a span.title {
            margin: 0 0 1em;
        }


        /* 下層ページ アバウトページ */
        .main #about.page_concept {
            width: 88%;
            margin: 100px auto 0;
        }

        .page_concept--contents01 .img_box {
            margin: 0 0 40px;
            display: grid;
            grid-template: 215px 170px / 1.15fr 1fr;
            gap: 19px;
        }

        @media(min-width: 769px) {
            .page_concept--contents01 .img_box {
                margin: 0 0 -145px;
                grid-template: 300px 135px 210px / 1fr 135px 135px;
                gap: 0;
            }
        }

        .page_concept--img.page_concept--img01 {
            grid-column: span 2;
        }

        @media(min-width: 769px) {
            .page_concept--img.page_concept--img01 {
                grid-column: 1 / 3;
                grid-row: 1 / 3;
            }
        }

        @media(min-width: 769px) {
            .page_concept--img.page_concept--img02 {
                display: none;
            }
        }

        @media(min-width: 769px) {
            .page_concept--img.page_concept--img03 {
                grid-column: 2 / 4;
                grid-row: 2 / 4;
            }
        }

        .page_concept--img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .main #about h2.page_concept--title {
            font-size: 15px;
            ///font-family: 'Special Elite', cursive;
            font-weight: 500;
        }

        .main #about .page_concept--contents01 h2.page_concept--title {
            margin: 0 0 15px;
        }

        .main #about .page_concept--contents02 h2.page_concept--title {
            margin: 0 0 40px;
        }

        @media(min-width: 769px) {
            .main #about .page_concept--contents02 h2.page_concept--title {
                margin: 0;
                overflow: hidden;
            }

            .main #about .page_concept--contents02 h2.page_concept--title span {
                position: relative;
            }

            .main #about .page_concept--contents02 h2.page_concept--title span::before {
                content: "";
                width: 100vw;
                height: 1px;
                background-color: #1A1A1A;
                position: absolute;
                right: 0;
                top: 50%;
                transform: translate(calc(100% + 50px), calc(-50% - 3px));
            }
        }

        .main #about .page_concept--introduction {
            padding: 0 0 50px;
            margin: 0 0 70px;
            border-bottom: 1px solid #1A1A1A;
        }

        @media(min-width: 769px) {
            .main #about .page_concept--introduction {
                border-bottom: none;
            }
        }

        .main #about .page_concept--introduction p {
            font-size: 12px;
            line-height: 2.4;
            letter-spacing: 0.1em;
        }

        .main #about .page_concept--contents02 {
            padding: 0 0 40px;
        }

        @media(min-width: 769px) {
            .main #about .page_concept--contents02 {
                padding: 0;
                display: grid;
                grid-template-columns: 1.1fr 1fr;
                align-items: center;
                gap: 0 40px;
            }
        }

        .main #about .page_concept--contents02 .page_concept--box h3 {
            font-size: 13px;
            ///font-family: 'Special Elite', cursive;
            font-weight: 500;
            letter-spacing: 0.1em;
            margin: 0 0 8px;
        }

        .main #about .page_concept--contents02 .page_concept--box p {
            font-size: 12px;
            line-height: 1.6;
            letter-spacing: 0.05em;
        }

        .main #about .page_concept--contents02 .page_concept--box p.space {
            margin: 0 0 35px;
        }


        /* 下層ページ ブログ記事一覧ページ */
        .main #about.blogListMain {
            width: 88%;
            margin: 100px auto 0;
        }

        .main #about.blogListMain .blog_inner {
            padding: 0 0 60px;
        }

        @media(min-width: 769px) {
            .main #about.blogListMain .blog_inner {
                padding: 0 0 80px;
            }
        }

        .main #about.blogListMain .blog_inner .blog_contents {
            height: auto;
        }

        .main #about.blogListMain .blog_inner .blog_contents .blog_body p.text {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        @media(min-width: 769px) {
            .main #about.blogListMain h2 {
                font-size: 24px;
            }
        }


        /* 下層ページ ブログページ */
        .main #about.blogDetail {
            width: 88%;
            margin: 100px auto 0;
        }

        .container .main #about.blogDetail>.blog_inner {
            padding: 0 0 40px;
        }

        @media(min-width: 769px) {
            .main #about.blogDetail .blog_title h2 {
                font-size: 24px;
            }
        }


        /* 下層ページ 問い合わせページ */
        .main .inquirySection {
            margin: 100px auto 0;
        }


        /* 下層ページ 特定商取引法～ページ プライバシーページ */
        #privacy,
        #law {
            margin: 100px auto 0 !important;
        }

        /* フッター */
        footer#mainFooter {
            text-align: center;
            padding: 0 0 30px;
            margin: 40px auto 0;
        }

        @media(min-width: 769px) {
            footer#mainFooter {
                width: 95%;
                max-width: 987px;
                padding: 0 0 50px;
                margin: 80px auto 0;
                display: grid;
                grid-template-columns: auto auto;
                justify-content: space-between;
                align-items: center;
            }
        }

        .footerMenu {
            margin: 0 0 20px;
        }

        @media(min-width: 769px) {
            .footerMenu {
                margin: 0;
            }
        }

        ul.footerMenu--ul {
            display: grid;
            grid-template-columns: auto auto;
            justify-content: center;
            gap: 0 40px;
        }

        /* @media(min-width: 769px) {
        ul.footerMenu--ul {
            flex-wrap: nowrap;
            justify-content: space-between;
        }
    } */

        ul.footerMenu--ul li {
            width: 100%;
            position: relative;
        }

        @media(min-width: 769px) {
            ul.footerMenu--ul li {
                width: auto;
                margin: 0 0 0 20px;
            }
        }

        ul.footerMenu--ul li::before {
            content: "";
            width: 12px;
            height: 1px;
            background-color: #1A1A1A;
            position: absolute;
            left: -5px;
            top: 50%;
            transform: translate(-100%, -50%);
        }

        @media(min-width: 769px) {
            ul.footerMenu--ul li::before {
                width: 15px;
            }
        }

        a.footerNav {
            color: #1A1A1A;
            font-size: 10px;
        }

        a.footerNav:hover {
            opacity: 0.5;
        }

        small.footer_copyright {
            font-size: 10px;
        }

        body.shop #mainFooter .footerMenu li.boxRight>div {
            display: flex;
            justify-content: center;
        }

        body.shop #mainFooter .footerMenu .twitter {
            margin: 0 0 0 8px;
        }

        @media(min-width: 769px) {
            body.shop #mainFooter .footerMenu li.boxRight {
                flex: 1;
            }

            body.shop #mainFooter .footerMenu li.boxRight>div {
                justify-content: flex-end;
            }
        }
    </style>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/jackmoore/colorbox@1.6.4/example1/colorbox.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lato:400,700">


    <style>
        #reportBtn a.cboxElement button {
            cursor: pointer;
        }

        #fixedHeader ul li {
            float: left;
        }

        #fixedHeader li.topRightNavLi a {
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 1px 0 2px rgba(150, 150, 150, 0.4);
            display: block;
            -webkit-font-smoothing: antialiased;
            margin: 1px 0 0;
            padding: 5px 15px;
            -webkit-transition-duration: 0.2s;
            -moz-transition-duration: 0.2s;
            -o-transition-duration: 0.2s;
            transition-duration: 0.2s;
        }

        #fixedHeader li.topRightNavLi a:hover {
            box-shadow: 0 0 0 1px rgba(150, 150, 150, 0.2);
            padding: 6px 15px 4px;
        }

        #fixedHeader li.topRightNavLi.base {
            margin: 0 10px 0 0;
        }

        body.shop {
            ///color: #000;
            font-size: 13px;
            line-height: 1.5;
            -webkit-text-size-adjust: none;
            word-break: break-all;
        }

        body {
            background-color: #ADC7C1;
            font-family: HiraMinProN-W3, "YuMincho", "メイリオ", Meiryo, sans-serif;
            color: #444444 !important;
        }


        body.shop #fixedHeader {
            padding: 5px 10px;
            position: fixed;
            right: 0;
            top: 0;
        }



        .pinnedBlog {
            padding: 0 0 34px;
        }

        .pinnedBlog .pinnedBlog_title {
            font-size: 12px;
            text-align: center;
        }

        .pinnedBlog .pinnedBlog_title::before {
            content: "\e919";
            font-family: "shopicon";
            padding: 0 5px 0 0;
        }

        .pinnedBlog .pinnedBlog_title a {
            color: inherit;
            display: inline;
        }

        .publish_date.blog_pinned::before {
            content: "\e929";
            font-family: "shopicon";
            padding: 0 2px 0 0;
        }

        /* body#shopTopPage .item {
        box-sizing: border-box;
        float: left;
        text-align: center;
        width: calc(50% - 4px);
        margin-right: 4px;
        margin-bottom: 8px;
    } */

        @media(min-width: 481px) and (max-width: 768px) {
            body#shopTopPage .item {
                width: calc(33% - 4px);
            }
        }

        @media(min-width: 769px) {
            body#shopTopPage .item {
                width: 210px;
            }

            body#shopTopPage .item {
                padding: 14px 0 0;
                margin: 0 18px 30px;
            }

            body#shopTopPage .item a .itemTitle h2 {
                width: 206px;
            }

            body#shopTopPage .item .itemImg {
                height: 210px;
                line-height: 208px;
                width: 210px;
            }

            body#shopTopPage .item .itemImg img {
                max-height: 206px;
                max-width: 206px;
            }

        }

        body#shopTopPage .item .itemTitle {
            margin: 20px 0 5px;
            text-align: center;
        }

        body#shopTopPage .item a {
            color: #4d4d4d;
        }


        body#shopTopPage .item a .itemTitle h2 {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin: 2px auto;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        body#shopTopPage .item .itemImg {
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
            margin: auto;
            overflow: hidden;
            padding: 1px;
            vertical-align: middle;
        }

        body#shopTopPage .item:hover .itemImg {
            border: 1px dotted #ed4242;
            padding: 0;
        }

        body#shopTopPage .item:hover a {
            color: #ed4242;
        }

        body#shopTopPage .item .itemImg a {
            display: block;
            position: relative;
        }

        body#shopTopPage .item .itemImg a::before {
            content: '';
            display: block;
            padding-top: 100%;
        }

        body#shopTopPage .item .itemImg img.image-resize {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }


        body#shopTopPage .item .itemImg a .soldout_cover {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 255, 255, 0.9);
            bottom: 0;
            filter: alpha(opacity=80);
            left: 0;
            opacity: 0.8;
            position: absolute;
            right: 0;
            top: 0;
            zoom: 1;
        }

        body#shopTopPage .item .itemImg a .soldout_cover p {
            color: #ed4242;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
        }

        body#shopTopPage .item .itemDetail .itemPrice {
            font-size: 10px;
            letter-spacing: 1px;
            text-align: center;
        }

        body#shopTopPage .item .itemDetail .discountPrice {
            color: #e75c5c;
            margin: 0;
        }

        body#shopTopPage .item .itemDetail .discountPrice__ratio {
            border: 1px solid #e75c5c;
            display: inline-block;
            font-size: 10px;
            font-weight: bold;
            line-height: 18px;
            margin-right: 5px;
            padding: 0 5px;
        }

        body#shopTopPage .item .itemDetail .discountPrice__calcPrice {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            line-height: 1.8;
            white-space: nowrap;
        }

        body#shopTopPage .item .comingSoon {
            color: #11beae;
            font-size: 14px;
            margin-top: 8px;
        }

        body#shopTopPage .item .preOrder,
        body#shopTopPage .item .lottery,
        body#shopTopPage .item .takeout,
        body#shopTopPage .item .community {
            border: 1px solid #252525;
            border-radius: 2px;
            color: #252525;
            display: inline-block;
            font-size: 10px;
            font-weight: bold;
            padding: 2px 6px;
            margin-top: 6px;
        }

        body#shopTopPage .item .community {
            background-color: #f2bb31;
            border: 1px solid #f2bb31;
            color: #fff;
        }

        body#shopDetailPage #slideImg .imgBox {
            border-radius: 10px;
            text-align: center;
        }

        body#shopDetailPage #purchase_form {
            color: #000;
            margin-bottom: 35px;
        }

        body#shopDetailPage #purchase_form select {
            cursor: pointer;
        }

        body#shopDetailPage #purchase_form #purchaseSelect {
            margin: 0;
        }

        body#shopDetailPage #purchase_form .purchaseElement {
            margin: 5px 0 15px;
            overflow: hidden;
        }

        body#shopDetailPage #purchase_form input,
        body#shopDetailPage #purchase_form select {
            width: 100%;
            display: block;
            box-sizing: border-box;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            word-wrap: normal;
        }

        body#shopDetailPage #purchase_form #itemSelect input::placeholder {
            font-size: 14px;
            color: #CCCCCC;
        }

        body#shopDetailPage #purchase_form label {
            font-size: 14px;
            margin: 16px 0 8px 0;
            line-height: 1em;
            display: block;
        }

        body#shopDetailPage #purchase_form .itemOptionElement,
        #variationSelectWrap {
            max-width: 100%;
        }

        body#shopDetailPage #purchase_form .itemOption__caption {
            font-size: 12px;
            margin: 8px 0 8px 0;
            line-height: 1.5em;
            display: block;
        }

        body#shopDetailPage #purchase_form .itemOption__bottomCaptionBlock {
            overflow: hidden;
        }

        body#shopDetailPage #purchase_form .itemOption__caption--error {
            float: left;
            font-size: 12px;
            line-height: 1em;
            display: block;
            color: #F07F7F;
            transform-style: preserve-3d;
        }

        body#shopDetailPage #purchase_form .itemOption__count {
            float: right;
            font-size: 12px;
            line-height: 1em;
            display: block;
            color: #777777;
        }

        body#shopDetailPage #purchase_form .itemOption__count--error {
            color: #F07F7F;
        }

        body#shopDetailPage #purchase_form #itemSelect .itemOption__input[data-dirty="true"][data-has-error="true"] {
            border: #F07F7F 1px solid;
        }

        body#shopDetailPage #purchase_form #itemSelect select.itemOption__select,
        body#shopDetailPage #purchase_form #itemSelect #valiationSelect,
        body#shopDetailPage #purchase_form #itemSelect #amountSelect {
            height: auto;
            white-space: normal;
            max-width: 100%;
            min-height: 2.1em;
            appearance: none;
            padding-right: 1em;
            line-height: initial;
            background-repeat: no-repeat;
            background-position: right 0.35em center;
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20xmlns%3Axlink%3D%22http%3A%2F%2Fwww.w3.org%2F1999%2Fxlink%22%20width%3D%2210%22%20height%3D%226%22%20viewBox%3D%220%200%2010%206%22%3E%0A%20%20%3Cdefs%3E%0A%20%20%20%20%3Cstyle%3E%0A%20%20%20%20%20%20.cls-1%20%7B%0A%20%20%20%20%20%20%20%20fill%3A%20%23fafafa%3B%0A%20%20%20%20%20%20%20%20fill-rule%3A%20evenodd%3B%0A%20%20%20%20%20%20%20%20filter%3A%20url(%23filter)%3B%0A%20%20%20%20%20%20%7D%0A%20%20%20%20%3C%2Fstyle%3E%0A%20%20%20%20%3Cfilter%20id%3D%22filter%22%20x%3D%220%22%20y%3D%220%22%20width%3D%2210%22%20height%3D%226%22%20filterUnits%3D%22userSpaceOnUse%22%3E%0A%20%20%20%20%20%20%3CfeFlood%20result%3D%22flood%22%20flood-color%3D%22%23333%22%20flood-opacity%3D%220.50%22%2F%3E%0A%20%20%20%20%20%20%3CfeComposite%20result%3D%22composite%22%20operator%3D%22in%22%20in2%3D%22SourceGraphic%22%2F%3E%0A%20%20%20%20%20%20%3CfeBlend%20result%3D%22blend%22%20mode%3D%22multiply%22%20in2%3D%22SourceGraphic%22%2F%3E%0A%20%20%20%20%3C%2Ffilter%3E%0A%20%20%3C%2Fdefs%3E%0A%20%20%3Cpath%20id%3D%22icon-arrow-down%22%20class%3D%22cls-1%22%20d%3D%22M5%2C6l5-6H0Z%22%2F%3E%0A%3C%2Fsvg%3E");
        }

        body#shopDetailPage #purchase_form #amountSelect {
            width: auto;
            max-width: 375px;
        }

        body#shopDetailPage #purchase_form .purchaseElement label {
            color: #000;
            font-size: 14px;
            margin-right: 10px;
        }

        body#shopDetailPage .report {
            text-align: left;
        }

        body#shopDetailPage .report a {
            color: #aaa;
            display: block;
            font-size: 11px;
            margin-right: 15px;
            padding-top: 3px;
            text-align: right;
        }

        body#shopDetailPage .report a:hover {
            text-decoration: underline;
        }

        body#shopDetailPage .itemPrice h2 {
            color: #262626;
            font-size: 24px;
            font-weight: normal;
            letter-spacing: 1px;
            margin: 30px 0;
            text-align: left;
        }

        body#shopDetailPage .itemPrice .discountPrice__default {
            color: #666;
            display: inline-block;
            font-size: 16px;
            line-height: 20px;
            margin-right: 10px;
            text-decoration: line-through;
            vertical-align: top;
        }

        body#shopDetailPage .itemPrice .discountPrice__ratio {
            border: 1px solid #e75c5c;
            color: #e75c5c;
            display: inline-block;
            font-size: 12px;
            font-weight: bold;
            line-height: 18px;
            padding: 0 5px;
            vertical-align: top;
        }

        body#shopDetailPage .itemPrice .discountPrice__calcPrice {
            color: #e75c5c;
            display: block;
            font-weight: bold;
            line-height: 1.3;
            padding: 10px 0 0;
        }

        body#shopDetailPage .purchase .itemPrice_soldout {
            margin-top: 25px;
        }

        body#shopDetailPage .purchase .itemPrice_soldout h2 {
            display: block;
            margin: 0;
            text-decoration: line-through;
        }

        body#shopDetailPage .purchase .itemPrice_soldout>span {
            color: #ed4242;
            display: block;
            font-size: 16px;
            margin-bottom: 20px;
        }

        body#shopDetailPage .purchase .comingSoon {
            color: #11beae;
            font-size: 19px;
            margin: 0 0 20px;
        }

        body#shopDetailPage .preOrder,
        body#shopDetailPage .lottery,
        body#shopDetailPage .takeout,
        body#shopDetailPage .community {
            margin: 16px 0;
        }

        body#shopDetailPage .preOrder__label,
        body#shopDetailPage .lottery__label,
        body#shopDetailPage .takeout__label {
            border: 1px solid #252525;
            border-radius: 2px;
            color: #252525;
            display: inline-block;
            font-size: 12px;
            font-weight: bold;
            padding: 4px 6px 4px;
            margin: 0 0 4px 0;
        }

        body#shopDetailPage .preOrder__data,
        body#shopDetailPage .lottery__data {
            font-size: 12px;
            color: #252525;
        }

        body#shopDetailPage .takeout .takeout__data {
            font-size: 12px;
            margin-top: 4px;
            display: block;
        }

        body#shopDetailPage .lottery>* {
            margin-bottom: 8px;
        }

        body#shopDetailPage #itemAttention {
            color: #868686;
            font-size: 11px;
            line-height: 1.5em;
            margin-bottom: 25px;
        }

        body#shopDetailPage #itemAttention .attention a {
            color: #868686;
        }

        body#shopDetailPage #itemAttention .attention a:hover {
            text-decoration: underline;
        }

        body#shopDetailPage #itemAttention .attention.deliveryShortestDay {
            border: 1px solid #11BEAE;
            border-radius: 2px;
            color: #11BEAE;
            display: inline-block;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 25px;
            padding: 5px;
            width: 100%;
            text-align: center;
        }

        body#shopDetailPage #itemAttention .attention.free {
            font-weight: bold;
        }

        body#shopDetailPage #itemAttention .attention.free .free__text {
            color: #11BEAE;
            font-weight: bold;
        }

        body#shopDetailPage #itemAttention .takeout__text {
            color: #252525;
            cursor: pointer;
            font-weight: bold;
            margin: 0 3px;
            text-decoration: underline;
        }

        body#shopDetailPage #itemAttention .attention.salesPeriod--term {
            background: #ceefeb;
            border: 1px solid #11beae;
            color: #11beae;
            font-size: 13px;
            font-weight: bold;
            line-height: 1.7;
            margin-bottom: 36px;
            padding: 10px;
        }

        body#shopDetailPage #itemAttention .attention.salesPeriod--willStart {
            background: #ceefeb;
            border: 1px solid #11beae;
            color: #11beae;
            font-size: 13px;
            font-weight: bold;
            line-height: 1.7;
            margin-bottom: 30px;
            padding: 10px;
            text-align: center;
        }

        body#shopDetailPage #itemAttention .attention.salesPeriod--finish {
            border: 1px solid #999;
            color: #999;
            font-size: 13px;
            font-weight: bold;
            line-height: 1.7;
            margin-bottom: 36px;
            padding: 10px;
            text-align: center;
        }

        body#shopDetailPage .itemDescription p {
            line-height: 24px;
        }

        body.shop #embedded-tag {
            font-size: 14px;
            letter-spacing: 1px;
            line-height: 24px;
            padding: 20px 0 0;
        }

        body#shopDetailPage #embedded-tag p {
            color: #000;
            margin: 0 0 5px;
        }

        body#shopDetailPage #embedded-tag textarea {
            border: 1px solid #e2e2e2;
            border-radius: 5px;
            color: #838383;
            padding: 5px;
            width: 100%;
        }

        body#shopDetailPage #purchase_form .purchaseButton {
            margin: 30px 0 0;
            text-align: center;
        }

        body#shopDetailPage #purchase_form .purchaseButton .purchaseButton__btn {
            background: #000;
            border: none;
            box-sizing: border-box;
            color: #fff;
            cursor: pointer;
            display: block;
            font-size: 12px;
            font-weight: bold;
            outline: none;
            padding: 14px 0;
            text-align: center;
            text-decoration: none;
            -webkit-transition-duration: 0.2s;
            -moz-transition-duration: 0.2s;
            -o-transition-duration: 0.2s;
            transition-duration: 0.2s;
            width: 100%;
        }

        body#shopDetailPage #purchase_form .purchaseButton .purchaseButton__btn.purchaseButton__btn--outOfStock {
            color: #fff;
            background: #888;
        }

        body#shopDetailPage #purchase_form .purchaseButton .purchaseButton__btn:hover {
            cursor: pointer;
            opacity: 0.7;
        }

        body#shopDetailPage #purchase_form .purchaseButton .purchaseButton__btn.purchaseButton__btn--comingSoonStay:disabled {
            cursor: not-allowed;
            opacity: 1;
        }

        body#shopDetailPage #purchase_form .purchaseButton .purchaseButton__btn.purchaseButton__btn--comingSoonStay {
            background: #eeeeee;
            color: #999999;
            cursor: not-allowed;
            opacity: 1;
        }

        body#shopDetailPage #purchase_form .purchaseButton .purchaseButton__btn.purchaseButton__btn--notApplying:disabled {
            cursor: not-allowed;
            opacity: 1;
        }

        body#shopDetailPage #purchase_form .purchaseButton .purchaseButton__btn:disabled {
            background: #eeeeee;
            color: #999999;
            cursor: not-allowed;
            opacity: 1;
        }

        body#shopDetailPage #purchase_form .purchaseButton .purchaseButton__btn--disabled {
            background: #eeeeee;
            color: #999999;
            cursor: not-allowed;
            opacity: 1;
        }

        body#shopDetailPage #purchase_form .purchaseButton .purchaseButton__btn:disabled:hover {
            opacity: 1;
        }

        body#shopDetailPage #purchase_form .purchaseButton .purchaseButton__btn--disabled:hover {
            opacity: 1;
        }

        body#shopDetailPage .shareButtons {
            display: flex;
        }

        body#shopDetailPage .shareButtons>div {
            margin-right: 4px;
        }



        #widget {
            margin: 0 !important;
        }

        #reportBtn {
            padding-bottom: 20px;
        }

        #twitter-widget-0 {
            width: 75px;
        }

        #twitter-widget-1 {
            width: 75px;
        }

        body.shop #mainFooter .footerMenu li .fb-like {
            margin-top: -5px;
        }

        .main {
            background: #fff;
            height: auto;
            margin: 0 auto;
            text-align: left;
            width: 960px;
        }

        .main #about {
            color: #535353;
            margin: 0 auto;
            padding: 85px 0;
            width: 820px;
        }

        .main #about h2 {
            color: #000;
            font-size: 18px;
            letter-spacing: 3px;
            margin-bottom: 24px;
            text-align: left;
            text-transform: uppercase;
        }

        @media(min-width: 769px) {
            .main #about h2 {
                font-size: 34px;
                margin-bottom: 60px;
            }
        }

        .main #about h3 {
            font-size: 28px;
        }

        .main #about p {
            font-size: 14px;
            line-height: 1.6em;
        }

        .main #about .social {
            margin: 40px 0 0;
            text-align: center;
            width: 100%;
        }

        .main #about .social>ul {
            display: inline-block;
        }

        .main #about .social ul li {
            float: left;
            margin-right: 15px;
        }

        .main #about .social ul li:last-child {
            margin-right: 0;
        }

        body.shop #mainFooter .footerMenu ul .social_btn {
            float: right;
            width: 215px;
        }

        body.shop #mainFooter .footerMenu ul .social_btn li {
            margin: 0;
        }

        body.shop #mainFooter .footerMenu ul .social_btn li.twitter {
            margin: -5px 0 0 0;
        }

        .inquirySection {
            padding: 60px;
        }

        .inquirySection h1 {
            color: #1a1a1a;
            font-size: 35px;
            letter-spacing: 3px;
            line-height: 35px;
            margin: 0 0 20px;
            text-align: left;
            text-transform: uppercase;
        }

        .inquirySection p {
            color: #000;
            font-size: 13px;
            line-height: 13px;
            text-align: left;
        }

        .inquirySection form {
            width: 100%;
        }

        @media(min-width: 769px) {
            .inquirySection form {
                margin: 40px auto 0;
                width: 652px;
            }
        }

        .inquirySection dl {
            text-align: left;
        }

        .inquirySection dl dt {
            color: #000;
            font-size: 16px;
            line-height: 16px;
            margin-bottom: 10px;
        }

        .inquirySection dl dt span {
            color: #fb7c8a;
            font-size: 11px;
            line-height: 11px;
            margin-left: 5px;
            vertical-align: baseline;
        }

        .inquirySection dl dd {
            margin-bottom: 20px;
        }

        .inquirySection dl dd input {
            box-sizing: border-box;
            border: 1px solid #c4c4c4;
            -webkit-border-radius: 5px;
            -moz-border-radius: 5px;
            -o-border-radius: 5px;
            border-radius: 5px;
            padding: 5px 10px;
            width: 100%;
        }

        .inquirySection dl dd textarea {
            box-sizing: border-box;
            border: 1px solid #c4c4c4;
            -webkit-border-radius: 5px;
            -moz-border-radius: 5px;
            -o-border-radius: 5px;
            border-radius: 5px;
            height: 135px;
            padding: 10px;
            width: 100%;
        }

        @media(min-width: 769px) {
            .inquirySection dl dd input {
                width: 630px;
            }

            .inquirySection dl dd textarea {
                width: 630px;
            }
        }

        @-moz-document url-prefix() {
            .inquirySection dl dd textarea {
                font-size: 11px;
            }
        }

        .inquirySection .control-panel input#buttonLeave {
            background-color: #000;
            border: none;
            color: #ccc;
            display: inherit;
            font-size: 12px;
            -webkit-font-smoothing: antialiased;
            font-weight: bold;
            letter-spacing: 5px;
            margin: 55px auto 0;
            padding: 14px 0;
            -webkit-transition-duration: 0.2s;
            -moz-transition-duration: 0.2s;
            -o-transition-duration: 0.2s;
            transition-duration: 0.2s;
            -webkit-transition-timing-function: ease-in-out;
            -moz-transition-timing-function: ease-in-out;
            -o-transition-timing-function: ease-in-out;
            transition-timing-function: ease-in-out;
            width: 290px;
        }

        .inquirySection .control-panel input#buttonLeave:hover {
            cursor: pointer;
            -ms-filter: "alpha(opacity=70)";
            filter: alpha(opacity=70);
            -moz-opacity: 0.7;
            -khtml-opacity: 0.7;
            opacity: 0.7;
        }

        #inquiryConfirmSection p {
            color: #000;
            font-size: 13px;
            line-height: 13px;
        }

        #inquiryConfirmSection dd {
            font-size: 12px;
            padding-left: 15px;
        }

        #inquiryCompleteSection p {
            line-height: 1.4em;
            margin: 30px 0 0;
        }

        #inquiryCompleteSection a {
            background-color: #000;
            color: #ccc;
            display: block;
            font-size: 12px;
            -webkit-font-smoothing: antialiased;
            font-weight: bold;
            letter-spacing: 5px;
            margin: 35px auto 0;
            padding: 14px 0;
            text-align: center;
            -webkit-transition-duration: 0.2s;
            -moz-transition-duration: 0.2s;
            -o-transition-duration: 0.2s;
            transition-duration: 0.2s;
            -webkit-transition-timing-function: ease-in-out;
            -moz-transition-timing-function: ease-in-out;
            -o-transition-timing-function: ease-in-out;
            transition-timing-function: ease-in-out;
            width: 290px;
        }

        #inquiryCompleteSection a:hover {
            -ms-filter: "alpha(opacity=70)";
            filter: alpha(opacity=70);
            -moz-opacity: 0.7;
            -khtml-opacity: 0.7;
            opacity: 0.7;
        }



        @media(max-width: 769px) {

            .main,
            #privacy,
            #law {
                width: 92%;
                margin: 0 auto;
                padding: 0;
            }

            .main #about,
            .main .inquirySection {
                width: 100%;
                padding: 0;
            }
        }


        body.shop #shopHeader nav ul#appsItemCategoryTag {
            display: block;
        }

        .template #category-menu .appsItemCategoryTag_child .appsItemCategoryTag_lowerchild {
            display: none;
        }

        @media(min-width: 769px) {
            .template #category-menu .appsItemCategoryTag_child .appsItemCategoryTag_lowerchild {
                display: none;
                left: 99%;
                top: 0;
                z-index: -1;
            }

            .template #category-menu .appsItemCategoryTag_lowerchild:hover,
            .template #category-menu .appsItemCategoryTag_child:hover .appsItemCategoryTag_lowerchild {
                display: block;
            }
        }

        .categoryTitle01 {
            font-size: 20px;
            font-weight: bold;
            line-height: 1.1;
            margin: 38px 0 0;
            text-align: center;
        }

        .childCategoryList01 {
            padding: 17px 0 0;
            text-align: center;
        }

        .childCategoryList01_child {
            display: inline-block;
            font-size: 14px;
            letter-spacing: -0.4em;
        }

        .childCategoryList01_link {
            display: inline-block;
            letter-spacing: normal;
            line-height: 2;
            padding: 0 15px;
        }

        .childCategoryList01_link:hover {
            text-decoration: underline;
        }

        body.template .etc-menu span {
            display: block;
            -webkit-font-smoothing: antialiased;
            text-transform: uppercase;
            -webkit-transition-duration: 0.3s;
            -moz-transition-duration: 0.3s;
            -o-transition-duration: 0.3s;
            transition-duration: 0.3s;
        }

        #appsItemDetailCustom #appsItemDetailCustomTag .appsItemDetailCustomTag_description {
            font-size: 13px;
        }

        @media(max-width: 768px) {
            .main .communityMain {
                width: 100%;
                padding: 0;
            }

            .main .communityMain .communityTitle {
                font-size: 18px;
            }

            .main .communityMain #limitedItem,
            .main .communityMain #limitedUrl {
                width: 100%;
            }

            .main .communityMain .communityItems,
            .main .communityMain #productsLimitedUrl {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
            }

            .main .communityMain .communityItems .communityItem {
                width: 31%;
                margin: 0 0 12px 0;
            }

            .main .communityMain .communityItems .communityItem .communityImageContainer {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main .communityMain .communityItems .communityItem .communityImageContainer::before {
                content: '';
                display: block;
                padding-top: 100%;
            }

            .main .communityMain .communityItems .communityItem .communityImageContainer .communityImageResize {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                object-fit: contain;
            }

            .main .communityMain #productsLimitedUrl .urlBox {
                width: 44%;
                margin: 0 0 12px 0 !important;
            }
        }

        @media(max-width: 480px) {
            .main .communityMain .communityContent {
                flex-direction: column;
            }

            .main .communityMain .communityContent .communityOverview,
            .main .communityMain .communityContent .communityNav {
                width: 100%;
                margin: 0;
            }

            .main .communityMain .communityItems .communityItem {
                width: 49%;
            }

            .main .communityMain #productsLimitedUrl .urlBox {
                width: 100%;
                margin: 0 0 12px 0 !important;
            }
        }
    </style>

    <!-- <link rel="stylesheet" href="style4.css"> -->
    <style type="text/css">
        .category {
            width: 90%;
            padding-top: 70px;
            margin: 50px auto;
        }

        .category .category-img {
            -o-object-fit: cover;
            object-fit: cover;
        }

        .category__container {
            margin-bottom: 2%;
        }

        .category__container__list {
            width: 100%;
        }

        .category__container p {
            padding: 10px;
            top: 50%;
        }

        .category__container img {
            width: 100%;
        }

        .category__container ul {
            display: flex;
            flex-wrap: wrap;
            margin: 0 auto;
        }

        .category__container ul li {
            flex: auto;
            width: 33.33%;
        }

        .category__container ul li a {
            display: block;
            margin: 15%;
        }

        .category__container ul li a img {
            -o-object-fit: contain;
            object-fit: contain;
        }

        .item-category {
            width: 90%;
            padding-top: 70px;
            margin: 50px auto;
        }

        .item-category ul {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 4%;
        }

        .item-category ul li {
            flex: auto;
            margin: 0 auto;
            width: 50%;
        }

        .item-category ul li a {
            display: block;
            position: relative;
            margin: 1%;
            border: #000 solid 1px;
            overflow: hidden;
        }

        .item-category ul li a:hover img {
            transform: scale(1.1);
            transition: transform 0.3s ease;
        }

        .item-category ul li a p {
            position: absolute;
            text-align: center;
            font-size: large;
            font-weight: 500;
            //background-color: rgba(255, 255, 255, 0.5);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            -webkit-transform: translate(-50%, -50%);
            -ms-transform: translate(-50%, -50%);
        }

        .item-category ul li a img {
            width: 100%;
            height: 100%;
            -o-object-fit: cover;
            object-fit: cover;
            opacity: 0.7;
        }

        @media (min-width: 769px) {
            .item-category ul {
                flex-wrap: wrap;
            }

            .item-category ul li {
                width: 33.33%;
            }
        }

        .location {
            text-align: center;
            margin-bottom: 30px;
            background-color: rgba(101, 101, 101, 0.0901960784);
            padding-bottom: 40px;
        }

        .location iframe {
            width: 90%;
            height: 500px;
            padding: 2%;
            border: solid 2px #000;
        }

        .location ul {
            text-align: initial;
            display: flex;
            flex-direction: column;
        }

        .location ul li {
            height: 100px;
            padding-top: 20px;
            padding-bottom: 25px;
            text-align: center;
            align-items: flex-start;
        }

        .location ul li h3 {
            margin-bottom: 4%;
        }

        .location ul li p {
            margin: 5px;
            padding: 0px;
        }

        .location ul li span {
            opacity: 0.6;
        }

        .youtube {
            margin: 0 auto;
            width: 100%;
        }

        @media (min-width: 1000px) {
            .category__container {
                display: flex;
            }

            .category__container .category-img {
                width: 170%;
                max-height: 900px;
                max-height: 1000px;
                max-width: 600px;
            }

            .category__container__list ul {
                flex-wrap: wrap;
            }

            .category__container__list ul li {
                width: 50%;
            }

            .category__container__list ul li img {
                width: 100%;
                height: 150px;
            }

            .location ul {
                flex-direction: row;
            }

            .location ul li {
                width: 50%;
            }
        }

        .sectionTitle {
            font-size: 150%;
            border-bottom: solid 2px #000;
            margin-bottom: 15px;
            font-weight: 120;
        }

        .subTitle {
            font-size: 150%;
        }

        .blog {
            text-align: center;
        }

        .blog__img {
            width: 100%;
            overflow: hidden;
        }

        .blog__text {
            margin-top: 7px;
            margin-bottom: 30px;
        }

        .blog__text__title {
            float: left;
            font-size: large;
            font-weight: 500;
        }

        .blog__text__date {
            float: right;
            top: 0%;
        }

        .blog__list {
            width: 100%;
        }

        .blog__list li {
            width: 100%;
            padding-top: 10px;
            padding-bottom: 20px;
        }

        .blog__list li a:hover img {
            width: 100%;
            transform: scale(1.1);
            transition: transform 0.3s ease;
        }

        .blog__list li img {
            width: 100%;
            height: 300px;
            -o-object-fit: cover;
            object-fit: cover;
        }

        @media (min-width: 769px) {
            .blog {
                height: 350px;
                margin-bottom: 10px;
            }

            .blog__list {
                display: flex;
            }

            .blog__list li {
                flex: auto;
                padding: 10px;
            }

            .blog__list img {
                width: 100%;
                height: 500px;
            }
        }
    </style>

    {block:IndexPage}
    {HeadLinkNextPrevTag}
    {/block:IndexPage}

    <!-- 必須 BackgroundTag -->
    <!-- バックグラウンドのタグ。styleタグとして出力されます。デザイン編集で設定した背景色、もしくは背景画像の内容が反映されます。 -->
    {BackgroundTag}
    <style type="text/css">
        {
            block: NavColor
        }

        .childCategoryList01_child,
        .childCategoryList01_link,
        .mainHeaderNavColor,
        .appsItemCategoryTag_lowerLink,
        .categoryTitle01,
        .footerNav {
            color: {
                NavColor
            }

            ;
        }

            {
            /block: NavColor
        }
    </style>

    {block:ItemPage}
    {MetaItemInfoTag}
    <link rel="stylesheet" href="https://thebase.in/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/gh/malihu/malihu-custom-scrollbar-plugin@3.1.5/jquery.mCustomScrollbar.min.css">
    {/block:ItemPage}

    {block:NotItemPage}
    {MetaShopInfoTag}
    {/block:NotItemPage}

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script
        src="https://cdn.jsdelivr.net/gh/jimyi/jquery_bottom@1b7e2204c9193647884581804011ceb5d1d95aac/jquery.bottom-1.0.min.js">
    </script>
    <script src="https://thebase.in/js/change_status.js?{UpdateTime}"></script>

    <!-- 必須 GoogleAnalyticsTag -->
    <!-- Google Analyticsのタグ。Google Analytics Appsで設定したタグがここに表示されます。
    (※)独自に用意したGoogle Analyticsタグを貼らないでください。 -->
    {GoogleAnalyticsTag}

    {block:AppsSearch}
    <link rel="stylesheet" type="text/css" href="https://thebase.in/search/css/shopTemplate/search.css?{UpdateTime}">
    {/block:AppsSearch}

    {block:AppsItemLabel}
    <link rel="stylesheet" type="text/css" href="https://thebase.in/item_label/css/ShopTemplate/style.css?{UpdateTime}">
    <script type="text/javascript" src="https://thebase.in/item_label/js/ShopTemplate/labelpostion.js?{UpdateTime}">
    </script>
    {/block:AppsItemLabel}

    {block:AppsBlog}
    <link href="{BlogFeedPageURL}" rel="alternate" type="application/rss+xml" title="Blog | {ShopName}">
    {/block:AppsBlog}

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Special+Elite&display=swap" rel="stylesheet">


    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet"
        href="https://basefile.akamaized.net/recollevin-base-shop/63cc9bbc4cb14/swiper-bundle.min.css" />
    <script src="https://basefile.akamaized.net/recollevin-base-shop/63cd3fe8bd960/swiper-bundle.min.js?{UpdateTime}">
    </script>
</head>

<body id="{block:IndexPage}shopTopPage{/block:IndexPage}{block:ItemPage}shopDetailPage{/block:ItemPage}"
    class="shop template">
    <div class="container">


        {block:AppsI18n}{AppsI18nTag}{/block:AppsI18n}
        <!-- 必須 BASEMenuTag -->
        <!-- BASEメニューのタグ。カートへのリンクとBASEへのリンクがアイコンで表示されます。BASEロゴ非表示App(有料)をインストールしている場合、BASEのロゴが非表示になります -->
        {BASEMenuTag}




        <script type="text/javascript">
            window.addEventListener('DOMContentLoaded', function() {
            const menu_button = document.getElementsByClassName('menu_button').item(0);
            const menu_container = document.getElementsByClassName('menu_container').item(0);

            if(menu_button) {
                menu_button.addEventListener('click', function() {
                    menu_container.classList.toggle('open_menu');
                },false );
            }
        });
        </script>


        {block:IndexPage}
        {block:NoIndexPageCategory}
        <!-- TOPページで出力 -->
        <script type="text/javascript">
            window.addEventListener('DOMContentLoaded', function() {
            const boxes = document.querySelectorAll('.top_header');
            const category_ul = document.getElementById('category_ul');

            const boxesArray = Array.prototype.slice.call(boxes, 0);

            const options = {
                root: null,
                rootMargin: "0px",
                threshold: 0.5
            };

            const observer = new IntersectionObserver(doWhenIntersect, options);

            boxesArray.forEach(function (box) {
                observer.observe(box);
            });

            function doWhenIntersect(entries) {
                const entriesArray = Array.prototype.slice.call(entries, 0);
                entriesArray.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        category_ul.classList.add('menu_scroll--show');
                    }else{
                        category_ul.classList.remove('menu_scroll--show');
                    }
                });
            }
        });
        </script>
        {/block:NoIndexPageCategory}
        {/block:IndexPage}


        <script type="text/javascript">
            window.addEventListener('DOMContentLoaded', function() {
            const category_button = document.getElementById('category_button');
            const category_ul = document.getElementById('category_ul');

            if(category_button) {
                category_button.addEventListener('click', function() {
                    category_ul.classList.toggle('menu_show');
                },false );
            }
        });
        </script>


        <div class="menu_container">
            <button class="menu_button">
            <span></span>
        </button>
            <nav class="menu_nav">
                <div class="nav_box menu_box">
                    <span class="title">
                    GUIDE
                    <div class="border"></div>
                    </span>
                    <ul class="menu_ul">
                        <li><a href="{IndexPageURL}">HOME</a></li>
                        <li><a href="{AboutPageURL}">CONCEPT</a></li>
                        {block:AppsBlog}
                        <li><a href="{BlogPageURL}">BLOG</a></li>
                        {/block:AppsBlog}
                        
                        {block:AppsMembership}
                        <li>
                            <a href="{MembershipPageURL}">RC MILE CLUB</a>
                        </li>
                
                        {/block:AppsMembership}
                        <!-- 必須 ContactPageURL -->
                        <!-- お問い合わせページのURL -->
                        <li><a href="{ContactPageURL}">CONTACT</a></li>
                        <li><a href="https://www.instagram.com/recollection__vintage/" target="_blank"
                                rel="noopener noreferrer"
                                class="img"><img src="https://basefile.akamaized.net/recollevin-base-shop/63d4a360618b7/instagram.png" alt="instagram"></a>
                        </li>
                    </ul>
                    {block:AppsItemCategory}

                    <span class="title{block:IndexPage}{block:NoIndexPageCategory} top_category--title{/block:NoIndexPageCategory}{/block:IndexPage}" id="category_button">
                    CATEGORIES
                    <div class="border"></div>
                    </span>
                    <ul class="category_ul{block:IndexPage}{block:NoIndexPageCategory} menu_scroll--show{/block:NoIndexPageCategory}{/block:IndexPage}"
                        id="category_ul">
                        <li>
                            <div id="category-menu">
                                <div class="category-list">
                                    {AppsItemCategoryCategoriesTag}
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                {/block:AppsItemCategory}
            </nav>
        </div>

        {block:IndexPage}
        <span id="max_page" style="display: none;">{MaxPageNumber}</span>
        <span id="next_page" style="display: none;">{NextPageNumber}</span>
        {/block:IndexPage}

        {block:IndexPage}
        {block:NoIndexPageCategory}
        <!-- TOPページで出力 -->
        <script type="text/javascript">
            window.addEventListener('DOMContentLoaded', function() {
            const swiper01 = new Swiper('.swiper01', {
                loop: true,
                allowTouchMove:false,
                effect: "fade",
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                speed: 5000,
                pagination: {
                    el: '.swiper-pagination01',
                },
            });

            setTimeout(function (){
                const swiper02 = new Swiper('.swiper02', {
                    loop: true,
                    allowTouchMove:false,
                    effect: "fade",
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    },
                    speed: 5000,
                pagination: {
                    el: '.swiper-pagination02',
                    type: 'fraction',
                    formatFractionCurrent: function (number) {
                        return '( ' + number + ' )';
                    },
                    formatFractionTotal: function (number) {
                        return '( ' + number + ' )';
                    },
                },
                });
            },600);


            document.querySelector( 'body' ).classList.add('loaded');

            const loader = document.getElementsByClassName("load");
            for (var i = 0; i < loader.length; i++) {
                loader[i].classList.add('loaded');
            }

        });
        </script>
        {/block:NoIndexPageCategory}
        {/block:IndexPage}


        <header id="mainHeader"
            class="wrapper{block:IndexPage}{block:NoIndexPageCategory} top_header{/block:NoIndexPageCategory}{/block:IndexPage}{block:AppsItemCategory}{block:IndexPageCategory} page_category--header{/block:IndexPageCategory}{/block:AppsItemCategory}">
            <div id="shopHeader">
                <!-- 必須 LogoTag -->
                <!-- ロゴのタグ。デザイン編集で設定したロゴ画像、もしくはロゴテキストが出力されます。 -->
                <h1 style="text-align:center;"><a href="{IndexPageURL}" id="logo" style="width: 50px; height: 50px;">{LogoTag}</a></h1>

            </div>

            {block:IndexPage}
            {block:NoIndexPageCategory}
            <!-- TOPページで出力 -->
            <div class="top_firstview">
                <div class="top_firstview--box swiper01">
                    <div class="swiper-wrapper">
                        <div class="top_firstview--img top_firstview--img01 swiper-slide">
                            <div class="box">
                                <div class="top_header--bird">
                                    <img src="https://basefile.akamaized.net/recollevin-base-shop/63cbfe2d5bf6e/top_header--bird.png" alt="">
                                </div>

                                <div class="top_header--text">
                                    <img src="https://basefile.akamaized.net/recollevin-base-shop/63cb965650eba/oubun.png" alt="">
                                </div>
                            </div>

                            <p class="logo">{LogoTag}</p>
                        </div>

                        <div class="top_firstview--img top_firstview--img03 swiper-slide">
                            <p class="logo"><img src="https://basefile.akamaized.net/recollevin-base-shop/63d4b193b737c/logo_white.png" alt="recollection vintage">
                            </p>
                        </div>

                        <div class="top_firstview--img top_firstview--img05 swiper-slide">
                            <p class="logo"><img src="https://basefile.akamaized.net/recollevin-base-shop/63d4b193b737c/logo_white.png" alt="recollection vintage">
                            </p>
                        </div>

                        <div class="top_firstview--img top_firstview--img07 swiper-slide">
                            <p class="logo"><img src="https://basefile.akamaized.net/recollevin-base-shop/63d4b193b737c/logo_white.png" alt="recollection vintage">
                            </p>
                        </div>
                    </div>
                </div>

                <div class="top_firstview--box swiper02">
                    <div class="swiper-wrapper">
                        <div class="top_firstview--img top_firstview--img02 swiper-slide">
                            <div class="box">
                                <div class="top_header--bird">
                                    <img src="https://basefile.akamaized.net/recollevin-base-shop/63cbfe2d5bf6e/top_header--bird.png" alt="">
                                </div>

                                <div class="top_header--text">
                                    <img src="https://basefile.akamaized.net/recollevin-base-shop/63cb965650eba/oubun.png" alt="">
                                </div>
                            </div>

                            <!-- <p class="logo"><img src="https://basefile.akamaized.net/recollevin-base-shop/63d4b177e74d5/logo.png" alt="recollection vintage"></p> -->
                            <p class="logo">{LogoTag}</p>
                        </div>

                        <div class="top_firstview--img top_firstview--img04 swiper-slide">
                            <p class="logo"><img src="https://basefile.akamaized.net/recollevin-base-shop/63d4b193b737c/logo_white.png" alt="recollection vintage">
                            </p>
                        </div>

                        <div class="top_firstview--img top_firstview--img06 swiper-slide">
                            <p class="logo"><img src="https://basefile.akamaized.net/recollevin-base-shop/63d4b193b737c/logo_white.png" alt="recollection vintage">
                            </p>
                        </div>

                        <div class="top_firstview--img top_firstview--img08 swiper-slide">
                            <p class="logo"><img src="https://basefile.akamaized.net/recollevin-base-shop/63d4b193b737c/logo_white.png" alt="recollection vintage">
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="swiper-pagination swiper-pagination01"></div>
            <div class="swiper-pagination swiper-pagination02"></div>
            {/block:NoIndexPageCategory}
            {/block:IndexPage}

            {block:AppsItemCategory}{block:IndexPageCategory}
            <!-- カテゴリーページで出力 -->
            <ul class="breadcrumb">
                <li><a href="{IndexPageURL}">HOME</a></li>
                <li>{IndexPageCategory}</li>
            </ul>
            <!-- {BreadcrumbTag} -->
            {/block:IndexPageCategory}{/block:AppsItemCategory}

        </header>






        {block:AppsItemCategory}{block:IndexPageCategory}
        <!-- カテゴリーページで出力 -->
        <div class="page_category">
            <h2 class="page_category--title">{IndexPageCategory}</h2>

            {block:HasAppsItemCategoryChildCategories}
            <ul class="childCategoryList01">
                {block:AppsItemCategoryChildCategories}
                <li class="childCategoryList01_child">
                    <a href="{AppsItemCategoryChildCategoryPageURL}"
                        class="childCategoryList01_link">{AppsItemCategoryChildCategoryName}</a>
                </li>
                {/block:AppsItemCategoryChildCategories}
            </ul>
            {/block:HasAppsItemCategoryChildCategories}
        </div>

        {block:HasItems}
        <section id="mainContent"
            class="itemList clearfix{block:AppsItemCategory}{block:IndexPageCategory} page_category--content{/block:IndexPageCategory}{/block:AppsItemCategory}">

            {block:Items}
            <div class="top_item part">
                <div class="itemImg">
                    <a href="{ItemPageURL}">
                        {block:AppsItemLabel}
                        {AppsItemLabelTag}
                        {/block:AppsItemLabel}
                        <img src="{block:ItemImage1}{ItemImage1URL-300}{/block:ItemImage1}{block:NoItemImage1}{ItemNoImageURL}{/block:NoItemImage1}" alt="{ItemTitle}" title="{ItemTitle}" class="image-resize top_item--img">
                                    {block:ItemNowOnSale}
                                        {block:NoItemStock}
                        <div class="soldout_cover">
                            <p>SOLD OUT</p>
                        </div>
                        {/block:NoItemStock}
                        {/block:ItemNowOnSale}
                        {block:ItemEndOfSale}
                        <div class="soldout_cover">
                            <p>SOLD OUT</p>
                        </div>
                        {/block:ItemEndOfSale}
                    </a>
                </div>
                <a href="{ItemPageURL}">
                    <div class="itemTitle">
                        <h2>{ItemTitle}</h2>
                    </div>
                    <ul class="itemDetail">
                        {block:NoItemProperPrice}
                        <!-- 定価 -->
                        <li class="itemPrice">{ItemPrice}</li>
                        {/block:NoItemProperPrice}
                        {block:HasItemProperPrice}
                        <!-- 割引 -->
                        <li class="discountPrice">
                            <span class="discountPrice__ratio">{ItemDiscountRate}</span>
                            <span class="discountPrice__calcPrice">{ItemPrice}</span>
                        </li>
                        {/block:HasItemProperPrice}
                    </ul>
                    {block:HasItemStock}
                    {block:ItemWatingForSale}
                    <p class="comingSoon">COMING SOON</p>
                    {/block:ItemWatingForSale}
                    {block:ItemNowOnSale}{block:ItemPreOrder}
                    <p class="preOrder">{lang:PreOrderItem}</p>
                    {/block:ItemPreOrder}{block:ItemLottery}
                    <p class="lottery">{lang:LotteryItem}</p>
                    {/block:ItemLottery}{block:ItemTakeout}
                    <p class="takeout">{lang:TakeoutItem}</p>
                    {/block:ItemTakeout}{block:ItemCommunityLimited}
                    <p class="community">{lang:CommunityLimitedItem}</p>
                    {/block:ItemCommunityLimited}{/block:ItemNowOnSale}
                    {/block:HasItemStock}
                    {block:NoItemStock}
                    {block:ItemWatingForSale}
                    <p class="comingSoon">COMING SOON</p>
                    {/block:ItemWatingForSale}
                    {/block:NoItemStock}
                </a>
            </div>
            {/block:Items}
        </section>

        <!-- TOPページで出力 -->
        <button class="more_button" id="more_items--button">
                <span>MORE ITEMS</span>
        </button>

        <script type="text/javascript">
            var process_flg = false;
            var end_flg = false;

            // $(window).bottom({proximity: 0.05});

            $('#more_items--button').on('click', function() {
                if (process_flg == false && end_flg == false) {
                    var max_page = $("#max_page").text();
                    var next_page = $('#next_page').text();
                    if (eval(max_page) >= eval(next_page)) {
                        $.ajax({
                            url: "{LoadItemsPageURL}" + next_page + "{LoadItemsPageURLParams}",
                            dataType: 'html',
                            beforeSend: function () {
                                process_flg = true;
                                $('#loading').css('display', 'block');
                            },
                            success: function (data) {
                                $('#mainContent').append(data);
                                next_page = eval(next_page) + 1;
                                $('#next_page').text(next_page);
                            },
                            complete: function () {
                                process_flg = false;
                                $('#loading').css('display', 'none');
                                $('#more_items--button').addClass('all_item--show');
                            }
                        });
                    } else {
                        end_flg = true;
                    }
                }
            });
        </script>


        <div id="loading" style="display: none;text-align: center;"><img src="/img/loading.gif" width="220" style="padding: 20px 0;;">
        </div>
        {/block:HasItems}
        {block:NoItems}
        <p style="text-align: center;" class="no_item--message">{lang:NoItemsMessage}</p>
        {/block:NoItems}
        {/block:IndexPageCategory}
        {/block:AppsItemCategory}



        {block:IndexPage}
        {block:NoIndexPageCategory}


        <!-- {block:AppsBlogArticleIsPinned}

        <div><a href="{AppsBlogArticlePageURL}">{AppsBlogArticleTitle}</a></div>
        {/block:AppsBlogArticleIsPinned} -->


        <section id="mainContent" class="category">
            <h1 class="sectionTitle">New Arrival</h1>
            {block:HasItems}
            <section id="mainContent"
                class="itemList clearfix{block:AppsItemCategory}{block:IndexPageCategory} page_category--content{/block:IndexPageCategory}{/block:AppsItemCategory}">
                {block:Items}
                <div class="top_item part">
                    <div class="itemImg">
                        <a href="{ItemPageURL}">
                            {block:AppsItemLabel}
                            {AppsItemLabelTag}
                            {/block:AppsItemLabel}
                            <img src="{block:ItemImage1}{ItemImage1URL-300}{/block:ItemImage1}{block:NoItemImage1}{ItemNoImageURL}{/block:NoItemImage1}" alt="{ItemTitle}" title="{ItemTitle}" class="image-resize top_item--img">
                    {block:ItemNowOnSale}
                    {block:NoItemStock}
                            <div class="soldout_cover">
                                <p>SOLD OUT</p>
                            </div>
                            {/block:NoItemStock}
                            {/block:ItemNowOnSale}
                            {block:ItemEndOfSale}
                            <div class="soldout_cover">
                                <p>SOLD OUT</p>
                            </div>
                            {/block:ItemEndOfSale}
                        </a>
                    </div>
                    <a href="{ItemPageURL}">
                        <div class="itemTitle">
                            <h2>{ItemTitle}</h2>
                        </div>
                        <ul class="itemDetail">
                            {block:NoItemProperPrice}
                            <!-- 定価 -->
                            <li class="itemPrice">{ItemPrice}</li>
                            {/block:NoItemProperPrice}
                            {block:HasItemProperPrice}
                            <!-- 割引 -->
                            <li class="discountPrice">
                                <span class="discountPrice__ratio">{ItemDiscountRate}</span>
                                <span class="discountPrice__calcPrice">{ItemPrice}</span>
                            </li>
                            {/block:HasItemProperPrice}
                        </ul>
                        {block:HasItemStock}
                        {block:ItemWatingForSale}
                        <p class="comingSoon">COMING SOON</p>
                        {/block:ItemWatingForSale}
                        {block:ItemNowOnSale}{block:ItemPreOrder}
                        <p class="preOrder">{lang:PreOrderItem}</p>
                        {/block:ItemPreOrder}{block:ItemLottery}
                        <p class="lottery">{lang:LotteryItem}</p>
                        {/block:ItemLottery}{block:ItemTakeout}
                        <p class="takeout">{lang:TakeoutItem}</p>
                        {/block:ItemTakeout}{block:ItemCommunityLimited}
                        <p class="community">{lang:CommunityLimitedItem}</p>
                        {/block:ItemCommunityLimited}{/block:ItemNowOnSale}
                        {/block:HasItemStock}
                        {block:NoItemStock}
                        {block:ItemWatingForSale}
                        <p class="comingSoon">COMING SOON</p>
                        {/block:ItemWatingForSale}
                        {/block:NoItemStock}
                    </a>
                </div>
                {/block:Items}
                {/block:HasItems}
            </section>
            <a href="https://recollevin.base.shop/categories/5661357">
                <button class="more_button">
                    <span>VIEW MORE</span>
                </button>
            </a>
        </section>

        <section id="mainContent" class="category">
            <h1 class="sectionTitle">Archive</h1>
            <div class="category__container">
                <img class="category-img" src="https://basefile.akamaized.net/recollevin-base-shop/6617feeeb18d9/stone_island_visual.jpg">
                <div class="category__container__list">
                    <ul>
                        <li><a
                                href="https://recollevin.base.shop/categories/5751047"><img src="https://basefile.akamaized.net/recollevin-base-shop/661583a55347a/StoneIsland.png" alt="Stone Island"></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5751048"><img src="https://basefile.akamaized.net/recollevin-base-shop/661583f719b3b/hermes.png" alt="Hermès"></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5789662"><img src="https://basefile.akamaized.net/recollevin-base-shop/666a7f4529519/arnys.png" alt="ARNYS"></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5788957"><img src="https://basefile.akamaized.net/recollevin-base-shop/661583c1a2430/C.P.Company.png" alt="C.P.COMPANY"></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5990432"><img src="https://basefile.akamaized.net/recollevin-base-shop/666a7f9e9bcce/charvet.png" alt="Charvet"></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5762084"><img src="https://basefile.akamaized.net/recollevin-base-shop/661583dc6814a/prada.png" alt="PRADA / Miu MIu"></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5840807"><img src="https://basefile.akamaized.net/recollevin-base-shop/666a7fb7c2801/jil-sander.png" alt="JIL SANDER"></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5751049"><img src="https://basefile.akamaized.net/recollevin-base-shop/6615841769ad9/dvn.png" alt="DRIES VAN NOTEN"></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5788895"><img src="https://basefile.akamaized.net/recollevin-base-shop/666a7ffb11bbb/Giorgio_Armani.png" alt="GIORGIO ARMANI"></a>
                        </li>
                        <li>
                            <a
                                href="https://recollevin.base.shop/categories/5788894"><img src="https://basefile.akamaized.net/recollevin-base-shop/666a80111da63/M2Bfg.png" alt="Marithé + François Girbaud"></a>
                        </li>
                        <li>
                            <a
                                href="https://recollevin.base.shop/categories/5796521"><img src="https://basefile.akamaized.net/recollevin-base-shop/666a8024d3bda/MaisonMartinMargiela.png" alt="Maison Martin Margiela"></a>
                        </li>
                        <li>
                            <a
                                href="https://recollevin.base.shop/categories/5788940"><img src="https://basefile.akamaized.net/recollevin-base-shop/666a80606e414/boneville.png" alt="Boneville"></a>
                        </li>


                    </ul>
                </div>
            </div>
            <a href="https://recollevin.base.shop/categories/5660981">
                <button class="more_button">
                    <span>MORE ITEMS</span>
                </button>
            </a>
        </section>


        <section id="mainContent" class="category">
            <h1 class="sectionTitle">Vintage</h1>
            <div class="category__container">
                <img class="category-img" src="https://basefile.akamaized.net/recollevin-base-shop/661f5ab52d7cf/IMG_67302.jpg">

                <div class="category__container__list">
                    <ul>
                        <li><a
                                href="https://recollevin.base.shop/categories/5803217"><img src="https://basefile.akamaized.net/recollevin-base-shop/661614c5e4c3f/barbour.png"></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5803223"><img src="https://basefile.akamaized.net/recollevin-base-shop/661614aea18c0/levis.png"></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5788899"><img src="https://basefile.akamaized.net/recollevin-base-shop/6616148466330/burberry.png" alt=""></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5803218"><img src="https://basefile.akamaized.net/recollevin-base-shop/6616146ed3f4f/belstaff.png" alt=""></a>
                        </li>
                        <li><a
                                href=""><img src="https://basefile.akamaized.net/recollevin-base-shop/6616144b4ba75/aquascutum.png" alt=""></a>
                        </li>
                        <li><a
                                href="https://recollevin.base.shop/categories/5661498"><img src="https://basefile.akamaized.net/recollevin-base-shop/66162c1ee9040/military.png"></a>
                        </li>
                    </ul>
                </div>
            </div>
            <a href="https://recollevin.base.shop/categories/5750400">
                <button class="more_button">
                    <span>MORE ITEMS</span>
                </button>
            </a>
        </section>









        <section id="mainContent" class="item-category">
            <h1 class="sectionTitle">Item Category</h1>
            <ul>
                <li><a href="https://recollevin.base.shop/categories/5661361">
                        <img src="https://basefile.akamaized.net/recollevin-base-shop/661f57c06c09b/IMG_6722.jpg" alt="">
                        <p class="subTitle">Outer</p>
                    </a>
                </li>
                <li><a href="https://recollevin.base.shop/categories/5661358">
                        <img src="https://basefile.akamaized.net/recollevin-base-shop/661f59b2ec7a3/IMG_672928129.jpg" alt="">
                        <p class="subTitle">Tops</p>
                    </a>
                </li>
                <li><a href="https://recollevin.base.shop/categories/5661363">
                        <img src="https://basefile.akamaized.net/recollevin-base-shop/661f59da29240/IMG_6727.jpg" alt="">
                        <p class="subTitle">Bottoms</p>
                    </a>
                </li>
                <li><a href="https://recollevin.base.shop/categories/5661365">
                        <img src="https://basefile.akamaized.net/recollevin-base-shop/661f5a03838e3/IMG_6728.jpg" alt="">
                        <p class="subTitle">Shoes</p>
                    </a>
                </li>
                <li><a href="https://recollevin.base.shop/categories/5611508">
                        <img src="https://basefile.akamaized.net/recollevin-base-shop/661f5a3901747/IMG_6726.jpg" alt="">
                        <p class="subTitle">Ladies</p>
                    </a>
                </li>
                <li><a href="https://recollevin.base.shop/categories/5661364">
                        <img src="https://basefile.akamaized.net/recollevin-base-shop/661f5a690036d/IMG_6724.jpg" alt="">
                        <p class="subTitle">Bag<br>Accesory</p>
                    </a>
                </li>
            </ul>

            <a href="https://recollevin.base.shop/categories/5661357">
                <button class="more_button">
                    <span>VIEW ALL</span>
                </button>
            </a>
        </section>


        <script>
            $(function(){
    $.ajax({
        url: '{BlogFeedPageURL}',
        type: 'GET',
        dataType: 'xml',
    })
    .done(function(data) {
        i = 1;
        $('item', data).each(function() {
            var link = $('link', this).text();
            var title = $('title', this).text();
            var image = $('image', this).text();
            var date = $('pubDate', this).text();
            var monthAndDate = getMonthAndDateFromPubDate(date); 
            // 先ほどの関数を使用して月日を取得
            var blog_content = '<li><a href="' + link + '"><div class="blog__img"><img src="' + image + '"></div><div class="blog__text"><p class="blog__text__title">' + title + '</p><p class="blog__text__date">'+ monthAndDate +'</p></div></a></li>';
//alert(link + ' : ' + title + ' : ' + image);
            $('#container').append(blog_content);
            if (i >= 3) {
                return false;
            }
            i++;
        });

         // pubdateから月日だけを取得する関数
        function getMonthAndDateFromPubDate(pubdate) {
            var date = new Date(pubdate);
            var year = date.getFullYear();
            var month = date.getMonth() + 1;
            var day = date.getDate();
            return year + '年' + month + '月' + day + '日';
    }
    });
});
   
        </script>
        <section id="mainContent" class="category">
            <h1 class="sectionTitle">Blog</h1>
            <div class="blog">
                <ul class="blog__list" id="container">
                </ul>
            </div>
            <a href="https://recollevin.base.shop/blog">
                <button class="more_button">
                    <span>READ MORE</span>
                </button>
            </a>
        </section>



        <section id="mainContent" class="category">
            <h1 class="sectionTitle">Feature</h1>
            <div class="youtube">
                <iframe width="100%" height="500px"
                    src="https://www.youtube.com/embed/aANTrJX0RYE?si=dISNdU9a7sdXXCj1&amp;autoplay=0&amp;controls=0&amp;start=47"
                    title="YouTube video player" frameborder="0"
                    allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen></iframe>
            </div>
        </section>



        <section id="mainContent" class="category">
            <h1 class="sectionTitle">Location</h1>
            <div class="location">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3353.4900631597147!2d130.70986587684942!3d32.80577788251356!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3540f54e24be27db%3A0xbd44160ce2f8efda!2srecollection%20vintage!5e0!3m2!1sja!2sjp!4v1709719660426!5m2!1sja!2sjp"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                <ul class="location__text">
                    <li>
                        <h3>ADDRESS</h3>
                        <p>〒860-0845<br>
            熊本県 熊本市 中央区 上通町 10-20 みどりビル 2階</p>
                        <p><span>2F Midori Building, 10-20 Kamitori-machi,<br>
            Chuo-ku, Kumamoto City, Kumamoto</span></p>
                    </li>
                    <li>
                        <h3>OPEN</h3>
                        <p>13:00-20:00</p>
                        <p><span>※最新の定休日営業時間は<br>インスタグラムでご確認ください。</span></p>
                    </li>
                </ul>
            </div>
        </section>






        {block:NotShopPublic}
        <p style="text-align: center;">{lang:NotShopPublicMessage}</p>
        {/block:NotShopPublic}






        {/block:IndexPage}
        {/block:NoIndexPageCategory}

        {block:ItemPage}
        <!-- 商品ページで出力 -->
        <section id="mainContent" class="wrapper clearfix">
            {IllegalReportMessageTag}
            <header>
                <h1 class="itemTitle">
                    {ItemTitle}{block:AppsDownload}{block:ItemDigitalContent}({ItemDigitalContent}){/block:ItemDigitalContent}{/block:AppsDownload}
                </h1>
            </header>

            <div class="item clearfix">
                <div class="itemImg clearfix">
                    <div class="itemImgSlide">
                        <ul id="slideImg">
                            <li>
                                <div class="imgBox"><a
                                        href="{block:ItemImage1}{ItemImage1URL-origin}{/block:ItemImage1}{block:NoItemImage1}{ItemNoImageURL}{/block:NoItemImage1}"
                                        class="ajax btn grn save" rel="group">
                                        {block:AppsItemLabel}
                                        {AppsItemLabelTag}
                                        {/block:AppsItemLabel}
                                        <img src="{block:ItemImage1}{ItemImage1URL-500}{/block:ItemImage1}{block:NoItemImage1}{ItemNoImageURL}{/block:NoItemImage1}" alt="{ItemTitle}" title=""></a>
                                </div>
                            </li>
                            {block:ItemImage2}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage2URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage2URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage2}
                            {block:ItemImage3}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage3URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage3URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage3}
                            {block:ItemImage4}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage4URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage4URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage4}
                            {block:ItemImage5}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage5URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage5URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage5}
                            {block:ItemImage6}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage6URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage6URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage6}
                            {block:ItemImage7}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage7URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage7URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage7}
                            {block:ItemImage8}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage8URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage8URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage8}
                            {block:ItemImage9}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage9URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage9URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage9}
                            {block:ItemImage10}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage10URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage10URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage10}
                            {block:ItemImage11}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage11URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage11URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage11}
                            {block:ItemImage12}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage12URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage12URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage12}
                            {block:ItemImage13}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage13URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage13URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage13}
                            {block:ItemImage14}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage14URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage14URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage14}
                            {block:ItemImage15}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage15URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage15URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage15}
                            {block:ItemImage16}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage16URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage16URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage16}
                            {block:ItemImage17}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage17URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage17URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage17}
                            {block:ItemImage18}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage18URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage18URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage18}
                            {block:ItemImage19}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage19URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage19URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage19}
                            {block:ItemImage20}<li style="display:none;">
                                <div class="imgBox"><a href="{ItemImage20URL-origin}" class="ajax btn grn save"
                                        rel="group"><img src="{ItemImage20URL-500}" alt="" title=""></a></div>
                            </li>{/block:ItemImage20}
                        </ul>
                    </div>
                    <ul id="slideImgPager">
                        <li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{block:ItemImage1}{ItemImage1URL-76}{/block:ItemImage1}{block:NoItemImage1}{ItemNoImageURL}{/block:NoItemImage1}" alt="{ItemTitle}" title="">
                                </div>
                            </a></li>
                        {block:ItemImage2}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage2URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage2}
                        {block:ItemImage3}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage3URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage3}
                        {block:ItemImage4}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage4URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage4}
                        {block:ItemImage5}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage5URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage5}
                        {block:ItemImage6}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage6URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage6}
                        {block:ItemImage7}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage7URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage7}
                        {block:ItemImage8}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage8URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage8}
                        {block:ItemImage9}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage9URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage9}
                        {block:ItemImage10}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage10URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage10}
                        {block:ItemImage11}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage11URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage11}
                        {block:ItemImage12}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage12URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage12}
                        {block:ItemImage13}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage13URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage13}
                        {block:ItemImage14}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage14URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage14}
                        {block:ItemImage15}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage15URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage15}
                        {block:ItemImage16}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage16URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage16}
                        {block:ItemImage17}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage17URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage17}
                        {block:ItemImage18}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage18URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage18}
                        {block:ItemImage19}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage19URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage19}
                        {block:ItemImage20}<li><a data-slide-index="{Counter}" href="">
                                <div class="smallImgBox"><img src="{ItemImage20URL-76}" alt="" title=""></div>
                            </a></li>{/block:ItemImage20}
                    </ul>
                </div>
                {block:AppsItemDetailCustom}
                {AdditionalItemDetail}
                {AdditionalItemDetailDefaultCssAndJs}
                {/block:AppsItemDetailCustom}
            </div>

            <div class="itemDescription">
                <p>{ItemDetail}</p>
            </div>

            <div class="purchase">
                <div
                    class="itemPrice {block:ItemNowOnSale}{block:NoItemStock}itemPrice_soldout{/block:NoItemStock}{/block:ItemNowOnSale} {block:ItemEndOfSale}itemPrice_soldout{/block:ItemEndOfSale}">
                    {block:NoItemProperPrice}
                    <!-- 定価 -->
                    <h2>{ItemPrice}</h2>
                    {/block:NoItemProperPrice}
                    {block:HasItemProperPrice}
                    <!-- 割引 -->
                    <h2 class="discountPrice">
                        <span class="discountPrice__default">{ItemProperPrice}</span><span class="discountPrice__ratio">{ItemDiscountRate}</span>
                        <span class="discountPrice__calcPrice">{ItemPrice}</span>
                    </h2>
                    {/block:HasItemProperPrice}

                    {block:ItemNowOnSale}{block:NoItemStock}
                    <span>SOLD OUT</span>
                    {/block:NoItemStock}{/block:ItemNowOnSale}
                    {block:ItemEndOfSale}
                    <span>SOLD OUT</span>
                    {/block:ItemEndOfSale}
                    {block:ItemWatingForSale}
                    <p class="comingSoon">{ItemSaleStatusTag}</p>
                    {/block:ItemWatingForSale}
                </div>
                <!-- 必須 ItemAttentionTag -->
                <!-- 商品ページの注意文のタグ -->
                {ItemAttentionTag}
                {block:PurchaseForm}
                {ItemSelectTag}
                {block:AppsCommunity}
                {CommunityPurchaseButton}
                {/block:AppsCommunity}
                {AppsAgeVerificationWarningTag}
                {PurchaseButton}
                {/block:PurchaseForm}
                <div class="shareButtons">
                    {SocialButtonTag}
                    <div class="twitter">
                        <a href="https://twitter.com/share" class="twitter-share-button" data-url="{ItemRedirectUrl}"
                            data-lang="ja" data-hashtags="{TwitterDataHashtags}"
                            data-via="{TwitterDataVia}">{lang:Tweet}</a>
                    </div>
                    <div class="facebook">
                        <div class="fb-share-button" data-layout="button_count" data-size="small"
                            data-mobile-iframe="true"><a class="fb-xfbml-parse-ignore" target="_blank"
                                href="https://www.facebook.com/sharer/sharer.php?u&amp;src=sdkpreparse">シェア</a></div>
                    </div>
                    {EmbedWidgetTag}
                </div>
                <div id="reportBtn">
                    <!-- 必須 IllegalReportTag -->
                    <!-- 商品ページの通報するのタグ -->
                    {IllegalReportTag}
                </div>
            </div>
            {block:AppsReview}
            {AppsReviewTag}
            {/block:AppsReview}

            {block:HasRelatedItems}
            <div class="related_items">
                <h2>関連商品</h2>
                <ul class="related_items--ul">
                    {block:RelatedItems}
                    <li class="related_items--li">
                        <a href="{RelatedItemPageURL}">
                            <img src="{RelatedItemImageURL-640}">
                        </a>
                        <a href="{RelatedItemPageURL}">
                            <span class="title">{RelatedItemTitle}</span>
                            <span class="price">{RelatedItemPrice}</span>
                        </a>
                    </li>
                    {/block:RelatedItems}
                </ul>
            </div>
            {/block:HasRelatedItems}

        </section>
        <script>
            /////画像スライド調整コード
            const smlImgBox = document.querySelectorAll('.smallImgBox > img');
            if (smlImgBox.length == 1){
                const slideImgPager = document.querySelector(' #slideImgPager');
                slideImgPager.style.display = 'none';
            };
        </script>

        <script src="https://cdn.jsdelivr.net/gh/jackmoore/colorbox@1.6.4/jquery.colorbox-min.js"></script>
        <script src="https://cdn.jsdelivr.net/gh/stevenwanderski/bxslider-4@4.2.15/dist/jquery.bxslider.min.js">
        </script>
        <script
            src="https://cdn.jsdelivr.net/gh/malihu/malihu-custom-scrollbar-plugin@3.1.5/jquery.mCustomScrollbar.concat.min.js">
        </script>

        <script>
            (function(win, doc, $) {
                'use strict';
                var COMMON = {};
                $(function() {
                    COMMON.init();
                });

                COMMON = {
                    init: function() {
                        $(window).on('load', function(){
                            COMMON.slide_img();
                            COMMON.colorbox();
                            COMMON.customScrollBar();
                        });
                    },
                    slide_img: function(){
                        $('#slideImg').bxSlider({
                            controls: false,
                            pagerCustom: '#slideImgPager',
                            adaptiveHeight: true,
                            mode: 'fade'
                        });
                    },
                    colorbox:function(){
                        $(".ajax").on('click', function(e) {e.preventDefault();});
                        $(".ajax").colorbox({className:'itemCb',maxWidth:'90%',maxHeight:'90%',current:false});
                    },
                    customScrollBar: function(){
                        $("#slideImgPager").mCustomScrollbar({
                            axis:"y",
                            theme:"dark-thin"
                        });
                    }
                };
            }(window, document, jQuery));
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
              const classAElement = document.querySelector('#appsItemDetailCustom');
              const classBElement = document.querySelector('.itemDescription');

              if (classAElement) {
                classBElement.style.display = 'none';
              } else {
                classBElement.style.display = 'block';
              }
            });
        </script>
        {/block:ItemPage}

        {block:AboutPage}
        <div class="main">
            <div id="about" class="page_concept">
                <div class="page_concept--contents01">
                    <div class="img_box">
                        <div class="page_concept--img page_concept--img01">
                            <img src="https://basefile.akamaized.net/recollevin-base-shop/63dd20ab6cc4b/consept_img01.jpg" alt="">
                        </div>

                        <div class="page_concept--img page_concept--img02">
                            <img src="https://basefile.akamaized.net/recollevin-base-shop/63dd20b447201/consept_img02.jpg" alt="">
                        </div>

                        <div class="page_concept--img page_concept--img03">
                            <img src="https://basefile.akamaized.net/recollevin-base-shop/63dd20be74b05/consept_img03.jpg" alt="">
                        </div>
                    </div>

                    <h2 class="page_concept--title">CONCEPT</h2>

                    <div class="page_concept--introduction">
                        <p>{ShopIntroduction}</p>
                    </div>
                </div>

                <div class="page_concept--contents02">
                    <h2 class="page_concept--title"><span>ACCESS INFO</span></h2>

                    <div class="page_concept--box">
                        <h3>ADDRESS</h3>
                        <p>熊本県熊本市中央区上通町10-20みどりビル 2階</p>
                        <p class="space">2F Midori Building, 10-20 Kamidori-machi, Chuo-ku, Kumamoto City, Kumamoto</p>

                        <h3>OPEN</h3>
                        <p>13:00-20:00</p>
                        <p>※最新の定休日営業時間はインスタグラムでご確認ください。</p>
                    </div>
                </div>
            </div>
        </div>
        {/block:AboutPage}

    {block:AppsMembership}
        <section id="mainContent">
            {block:MembershipPage}
            <!-- 「メンバーシップ App」をインストールしているとき -->
            {PageContents}
            {/block:MembershipPage}

            {block:MembershipMyPage}
            <!-- メンバーシップのマイページであるとき(「メンバーシップ App」のインストールが必要) -->
            {PageContents}
            {/block:MembershipMyPage}

            {block:MembershipLoginPage}
            <!-- メンバーシップのログインページであるとき(「メンバーシップ App」のインストールが必要) -->
            {PageContents}
            {/block:MembershipLoginPage}
        </section>

    {/block:AppsMembership}
    

        {block:ContactPage}
        {ContactContentsTag}
        {/block:ContactPage}
        {block:PrivacyPage}
        {PrivacyContentsTag}
        {/block:PrivacyPage}
        {block:LawPage}
        {LawContentsTag}
        {/block:LawPage}
        {block:BlogPage}
        {BlogContentsTag}
        {/block:BlogPage}
        {block:CommunityPage}
        {CommunityContentsTag}
        {/block:CommunityPage}

        <footer id="mainFooter" class="wrapper clearfix">
            <div class="footerMenu">
                <ul class="clearfix footerMenu--ul">
                    <!-- 必須 PrivacyPageURL -->
                    <!-- 特商法ページのURL -->
                    <li><a class="footerNav" href="{LawPageURL}">{lang:Law}</a></li>

                    <!-- 必須 PrivacyPageURL -->
                    <!-- プライバシーポリシーページのURL -->
                    <li><a class="footerNav" href="{PrivacyPageURL}">{lang:Privacy}</a></li>
                </ul>
            </div>

            <small class="footer_copyright">©recollection / Online store All rights reserved.</small>
        </footer>

        <input id="base_url" type="hidden" value="{ShopURL}">
        <!-- script:Facebook -->
        <div id="fb-root"></div>
        <script>
            (function(d, s, id) {
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    js.src = "//connect.facebook.net/ja_JP/sdk.js#xfbml=1&appId=350947278320210&version=v2.0";
    fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
        </script>

        <!-- script:Twitter -->
        <script>
            !function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0],p=/^http:/.test(d.location)?'http':'https';if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src=p+'://platform.twitter.com/widgets.js';fjs.parentNode.insertBefore(js,fjs);}}(document, 'script', 'twitter-wjs');
        </script>
    </div>
</body>

</html>
{/block:NotLoadItemsPage}

{block:LoadItemsPage}
{block:Items}
<div class="top_item  part">
    <div class="itemImg">
        <a href="{ItemPageURL}">
            {block:AppsItemLabel}
            {AppsItemLabelTag}
            {/block:AppsItemLabel}
            <img src="{block:ItemImage1}{ItemImage1URL-300}{/block:ItemImage1}{block:NoItemImage1}{ItemNoImageURL}{/block:NoItemImage1}" alt="{ItemTitle}" title="{ItemTitle}" class="image-resize top_item--img">
                {block:ItemNowOnSale}
                    {block:NoItemStock}
            <div class="soldout_cover">
                <p>SOLD OUT</p>
            </div>
            {/block:NoItemStock}
            {/block:ItemNowOnSale}
            {block:ItemEndOfSale}
            <div class="soldout_cover">
                <p>SOLD OUT</p>
            </div>
            {/block:ItemEndOfSale}
        </a>
    </div>
    <a href="{ItemPageURL}">
        <div class="itemTitle">
            <h2>{ItemTitle}</h2>
        </div>
        <ul class="itemDetail">
            {block:NoItemProperPrice}
            <li class="itemPrice">{ItemPrice}</li>
            {/block:NoItemProperPrice}
            {block:HasItemProperPrice}
            <li class="discountPrice">
                <span class="discountPrice__ratio">{ItemDiscountRate}</span>
                <span class="discountPrice__calcPrice">{ItemPrice}</span>
            </li>
            {/block:HasItemProperPrice}
        </ul>
        {block:HasItemStock}
        {block:ItemWatingForSale}
        <p class="comingSoon">COMING SOON</p>
        {/block:ItemWatingForSale}
        {block:ItemNowOnSale}{block:ItemPreOrder}
        <p class="preOrder">{lang:PreOrderItem}</p>
        {/block:ItemPreOrder}{block:ItemLottery}
        <p class="lottery">{lang:LotteryItem}</p>
        {/block:ItemLottery}{block:ItemTakeout}
        <p class="takeout">{lang:TakeoutItem}</p>
        {/block:ItemTakeout}{block:ItemCommunityLimited}
        <p class="community">{lang:CommunityLimitedItem}</p>
        {/block:ItemCommunityLimited}{/block:ItemNowOnSale}
        {/block:HasItemStock}
        {block:NoItemStock}
        {block:ItemWatingForSale}
        <p class="comingSoon">COMING SOON</p>
        {/block:ItemWatingForSale}
        {/block:NoItemStock}
    </a>
</div>
{/block:Items}
{/block:LoadItemsPage}

{block:AppsSearch}
<script>
    $(function(){
        var _color = $('#x_iconSearch').css('color');
        $('#x_itemSearchForm').css('border-color' , _color);
    });
</script>
{/block:AppsSearch}