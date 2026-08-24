@extends('layout.main') @section('content')
<section class="forms mg-grade-page">
    <div class="container-fluid">
        <div class="mg-grade-page__hero">
            <div>
                <p class="mg-grade-page__eyebrow">{{ trans('file.Character Points') }}</p>
                <h1 class="mg-grade-page__title">{{ trans('file.Grade Candidate') }}</h1>
                @if($candidate_name)
                    <p class="mg-grade-page__candidate">{{ $candidate_name }}</p>
                @else
                    <p class="mg-grade-page__sub">Select a candidate and enter each criterion score. Do not exceed Max.</p>
                @endif
            </div>
            <div class="mg-grade-page__badge">Max 100</div>
        </div>

        <div class="card mg-grade-page__card">
            <div class="card-body">
                @if(!empty($grading_disabled))
                    <div class="alert alert-warning">{{ trans('file.Grading is not enabled yet') }} — no candidates are listed until grading is enabled in General Settings.</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-validation" role="alert">
                        <strong>Could not save.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('character_points.store') }}" method="POST" id="character-point-form">
                    @include('character_points._form')
                </form>
            </div>
        </div>
    </div>
</section>

<style>
.mg-grade-page { padding-bottom: 28px; }
.mg-grade-page__hero {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 16px;
    background: linear-gradient(135deg, #0a2350 0%, #1d4ed8 100%);
    color: #fff; border-radius: 18px; padding: 20px 18px; margin-bottom: 16px;
    box-shadow: 0 12px 30px rgba(10,35,80,.22);
}
.mg-grade-page__eyebrow {
    margin: 0 0 4px; font-size: 12px; letter-spacing: .06em; text-transform: uppercase;
    color: #f5c518; font-weight: 700;
}
.mg-grade-page__title { margin: 0; font-size: 1.45rem; font-weight: 800; line-height: 1.2; }
.mg-grade-page__candidate {
    margin: 8px 0 0; font-size: 1.05rem; font-weight: 700; color: #f5c518;
}
.mg-grade-page__sub { margin: 8px 0 0; font-size: 13px; color: rgba(255,255,255,.82); max-width: 36rem; }
.mg-grade-page__badge {
    flex-shrink: 0; align-self: center; padding: 10px 14px; border-radius: 14px;
    background: rgba(255,255,255,.12); border: 1px solid rgba(245,197,24,.45);
    color: #f5c518; font-weight: 800; font-size: 13px;
}
.mg-grade-page__card {
    border: 0; border-radius: 18px; box-shadow: 0 10px 28px rgba(15,23,42,.06);
    overflow: visible;
}
.mg-grade__field .bootstrap-select { width: 100% !important; }
.mg-grade__field .bootstrap-select > .dropdown-toggle {
    height: 44px; border: 1px solid #cbd5e1; border-radius: 12px;
    background: #fff !important; color: #0a2350 !important;
    box-shadow: none; display: flex; align-items: center; padding: 8px 14px;
    font-weight: 600;
}
.mg-grade__field .bootstrap-select > .dropdown-toggle:focus,
.mg-grade__field .bootstrap-select > .dropdown-toggle:hover {
    background: #fff !important; color: #0a2350 !important; border-color: #0a2350;
}
.mg-grade-page__card .card-body { padding: 18px; }
@media (max-width: 767.98px) {
    .mg-grade-page { padding-left: 0; padding-right: 0; overflow-x: hidden; }
    .mg-grade-page__hero { flex-direction: column; padding: 12px; gap: 8px; border-radius: 14px; }
    .mg-grade-page__title { font-size: 1.15rem; }
    .mg-grade-page__candidate { font-size: .95rem; word-break: break-word; }
    .mg-grade-page__badge { align-self: flex-start; padding: 8px 12px; font-size: 12px; }
    .mg-grade-page__card { border-radius: 14px; }
    .mg-grade-page__card .card-body { padding: 10px; }
}
@media (min-width: 768px) {
    .mg-grade-page__title { font-size: 1.75rem; }
    .mg-grade-page__card .card-body { padding: 24px; }
}
</style>

<script type="text/javascript">
    $("ul#character-point").siblings('a').attr('aria-expanded','true');
    $("ul#character-point").addClass("show");
    $("ul#character-point #character-point-menu-create").addClass("active");

    $(function () {
        ['#character_id', '#candidate_id'].forEach(function (sel) {
            var $el = $(sel);
            if (!$el.length || !$.fn.selectpicker) return;
            try { $el.selectpicker('destroy'); } catch (e) {}
            $el.selectpicker({
                liveSearch: true,
                style: 'btn btn-light',
                width: '100%',
                container: 'body'
            });
        });
        if (typeof window.mgGradeRefreshScores === 'function') {
            window.mgGradeRefreshScores();
        }
    });
</script>
@endsection
