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
@endsection



