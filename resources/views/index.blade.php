@extends('templates.base::layouts.master')

@section('head')
<style>
    html:has(body.MobileApp),
    body.MobileApp { overflow-x: hidden; }
    /* The shared menu skin hides the nav at 1280px. The demo keeps HOME
       on the purple bar through that width, and collapses it under 1024px. */
    @media (min-width: 1025px) {
        body.MobileApp .navigation-holder .mw-vhmbgr--navigation {
            display: block !important;
        }
        body.MobileApp .navigation-holder .mw-vhmbgr-wrapper {
            display: none !important;
        }
    }
    body.MobileApp #link-header-layout-btn {
        background-color: #7300ff !important;
        border-color: transparent !important;
        color: #ffffff !important;
    }
    body.MobileApp .top-header-background {
        box-sizing: border-box;
        height: 67px !important;
        min-height: 67px !important;
        display: flex !important;
        align-items: center !important;
    }
    body.MobileApp .navigation-holder a.nav-link {
        box-sizing: border-box;
        height: 40px !important;
        padding: 0 15px !important;
        line-height: 40px !important;
        display: inline-flex !important;
        align-items: center !important;
    }
    body.MobileApp .navigation-holder a.nav-link.active {
        width: 78px !important;
        padding: 0 !important;
        justify-content: center !important;
    }
    body.MobileApp .ma-footer {
        background: rgb(43, 43, 43);
        color: #fff;
        box-sizing: border-box;
        min-height: 447px;
        padding: 50px 75px 8px;
        display: flex;
        flex-direction: column;
    }
    body.MobileApp .ma-footer p { color: #fff; margin: 0 0 16px; font-size: 16px; line-height: 24px; }
    body.MobileApp .ma-foot {
        display: grid;
        grid-template-columns: 450px 356px 261px;
        column-gap: 24px;
        justify-content: start;
    }
    body.MobileApp .ma-x {
        display: inline-block;
        margin: 0 0 4px;
        color: #fff;
        font-size: 49px;
        font-weight: 600;
        line-height: 70px;
        text-decoration: none;
    }
    body.MobileApp .ma-lead { font-size: 17px; line-height: 23px; max-width: 450px; margin-bottom: 28px; }
    body.MobileApp .ma-badges { display: flex; gap: 0; margin: 0 0 32px; }
    body.MobileApp .ma-badges img { width: 200px; height: 54px; display: block; object-fit: fill; }
    body.MobileApp .ma-home {
        display: inline-block;
        color: rgb(115, 0, 255);
        font-size: 16px;
        font-weight: 400;
        line-height: 40px;
        text-decoration: none;
    }
    body.MobileApp .ma-mail { color: rgb(115, 0, 255); text-decoration: none; }
    body.MobileApp .ma-footer p.ma-copy { text-align: center; margin: 28px 0 0; color: #fff; width: auto; max-width: 100%; }
    /* Plan buttons: Get Started is the light pink, Go Pro is the solid pink. */
    body.MobileApp section[field="layout-price-lists-skin-7-module-layouts-1--8"] button.btn.btn-secondary {
        background: rgb(255, 182, 182) !important;
        border-color: rgb(255, 97, 97) !important;
        color: #fff !important;
    }
    body.MobileApp section[field="layout-price-lists-skin-7-module-layouts-1--8"] button.btn:not(.btn-secondary) {
        background: rgb(255, 97, 97) !important;
        border-color: rgb(255, 97, 97) !important;
        color: #fff !important;
    }
    @media (min-width: 1025px) and (max-width: 1279px) {
        body.MobileApp .ma-footer { padding-left: 24px; padding-right: 24px; }
        body.MobileApp .ma-foot { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 1024px) {
        body.MobileApp .top-header-background {
            height: 75px !important;
            min-height: 75px !important;
        }
        body.MobileApp button.mw-vhmbgr-wrapper {
            width: 25px !important;
            height: 25px !important;
            min-width: 25px !important;
            min-height: 25px !important;
            padding: 0 !important;
        }
        body.MobileApp button.mw-vhmbgr-wrapper svg {
            width: 25px !important;
            height: 25px !important;
        }
        body.MobileApp .ma-foot { grid-template-columns: 1fr; }
        body.MobileApp .ma-footer { padding-left: 20px; padding-right: 20px; }
        body.MobileApp .ma-badges { flex-direction: column; align-items: flex-start; width: 200px; }
        body.MobileApp .ma-badges img { width: 200px; height: 54px; flex: none; }
        body.MobileApp section[field="layout-content-skin-43-module-layouts-1--4"] h2.element,
        body.MobileApp section[field="layout-content-skin-43-module-layouts-1--4"] h2.element :is(b, span),
        body.MobileApp section[field="layout-titles-skin-2-module-layouts-1--5"] h2.element,
        body.MobileApp section[field="layout-titles-skin-2-module-layouts-1--5"] h2.element :is(b, span) {
            font-size: 24.71px !important;
            font-weight: 400 !important;
            line-height: 37.065px !important;
        }
        body.MobileApp section[field="layout-price-lists-skin-7-module-layouts-1--8"] h2.element,
        body.MobileApp section[field="layout-price-lists-skin-7-module-layouts-1--8"] h2.element :is(b, span) {
            font-size: 27.85px !important;
            font-weight: 400 !important;
            line-height: 41.775px !important;
        }
        body.MobileApp section[field="layout-price-lists-skin-7-module-layouts-1--8"] h2.element {
            max-width: 287px;
            margin-left: auto;
            margin-right: auto;
        }
    }
    /* Desktop future heading: the saved spans are 62px and wrap the first sentence. */
    @media (min-width: 1025px) {
        body.MobileApp section[field="layout-titles-skin-2-module-layouts-1--5"] h2.element,
        body.MobileApp section[field="layout-titles-skin-2-module-layouts-1--5"] h2.element :is(b, span) {
            font-size: 52px !important;
            line-height: 78px !important;
        }
        body.MobileApp section[field="layout-titles-skin-2-module-layouts-1--5"] h2.element :is(b, span) {
            font-weight: 600 !important;
        }
    }
</style>
@endsection

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        <module type="layouts" template="header/skin-6"/>
        <module type="layouts" template="features/skin-4"/>
        <module type="layouts" template="titles/skin-2"/>
        <module type="layouts" template="videos/skin-2"/>
        <module type="layouts" template="content/skin-43"/>
        <module type="layouts" template="titles/skin-2"/>
        <module type="layouts" template="features/skin-3"/>
        <module type="layouts" template="contacts/skin-2"/>
        <module type="layouts" template="price_lists/skin-7"/>
     </div>
    <footer class="ma-footer">
        <div class="ma-foot">
            <div>
                <b class="ma-x">X</b>
                <p class="ma-lead">Download our X app from the best marketplaces</p>
                <div class="ma-badges">
                    <img src="{{ template_asset('resources/assets/img/content/ppleapp-1png.png') }}" alt="" width="200" height="54">
                    <img src="{{ template_asset('resources/assets/img/content/oogleapp-1png.png') }}" alt="" width="200" height="54">
                </div>
                <a class="ma-home" href="#home">HOME</a>
            </div>
            <div>
                <p>Phone</p>
                <p>123-456-7890</p>
                <p>Email</p>
                <p><a class="ma-mail" href="mailto:mail@yourcompany.com">mail@yourcompany.com</a></p>
                <p>Social</p>
            </div>
            <div>
                <p>California</p>
                <p>21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                <p>New York</p>
                <p>74 Howell Islands Suite 834 Rochester, NY</p>
            </div>
        </div>
        <p class="ma-copy">&copy; All Rights Reserved.</p>
    </footer>
    <script>
        document.querySelectorAll('section[field="layout-price-lists-skin-7-module-layouts-1--8"] button.btn:not(.btn-secondary)').forEach(function (btn) {
            if (btn.textContent.trim() === 'Go Pro') {
                btn.textContent = 'Switch to Pro';
            }
        });
    </script>
@endsection



