@if(!empty($school['mission_objectives']) || !empty($school['short_term_objectives']))
<div class="home-objectives" style="margin-top: 2rem;">
    <div class="grid-2">
        @if(!empty($school['mission_objectives']))
        <div class="card">
            <h3>School Mission Objectives</h3>
            <div class="prose">
                <x-plain-text :text="$school['mission_objectives']" />
            </div>
        </div>
        @endif
        @if(!empty($school['short_term_objectives']))
        <div class="card">
            <h3>Short-Term Objectives</h3>
            <div class="prose">
                <x-plain-text :text="$school['short_term_objectives']" />
            </div>
        </div>
        @endif
    </div>
</div>
@endif