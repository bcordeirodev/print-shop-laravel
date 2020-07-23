<section class="grid simple">
    <header class="grid-title no-border {{ (isset($clickable) && $clickable == 'true') ? 'clickable' : ''}}">
        <h2>{{ isset($title) ? $title : ''}}</h2>
        <div class="tools">
            <a href="javascript:;" class="collapse"></a
        </div>
    </header>
    <div class="grid-body no-border">
        {{ $slot }}
    </div>
</section>