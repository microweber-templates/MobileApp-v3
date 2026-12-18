@extends('templates.base::layouts.master')

@section('head')
<style>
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
        background: #111;
        color: #fff;
        padding: 48px 24px 28px;
    }
    body.MobileApp .ma-footer a,
    body.MobileApp .ma-footer p,
    body.MobileApp .ma-footer strong {
        color: #fff;
    }
    body.MobileApp .ma-foot {
        max-width: 1120px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 28px;
    }
    body.MobileApp .ma-copy { text-align: center; margin: 28px 0 0; }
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
                <strong>X</strong>
                <p>Download our X app from the best marketplaces</p>
            </div>
            <div>
                <strong>HOME</strong>
                <p>Phone</p>
                <p>123-456-7890</p>
                <p>Email</p>
                <p>mail@yourcompany.com</p>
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
@endsection



