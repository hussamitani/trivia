@extends(($quizVariant ?? null) ? "variants.v{$quizVariant}.layout" : 'layouts.app')
@section('content')

    <livewire:new-attempt :quiz_id="$quiz->id" />
@endsection
