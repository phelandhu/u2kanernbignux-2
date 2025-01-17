<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <div>
            Your {{ $survey[0]["name"] }} results
        </div>
        @foreach ($survey[0]["question"] as $question)
            <p>{{ $question["question_number"] }}. <b>{{ $question["question"] }}</b></p>
            @php($var = $surveyResponse['answer'.$question["question_number"]])
            @foreach ($question["answer"] as $answer)
                @if($answer["placement"] == $var)
                    <p>
                        <span><b>{{ $answer["placement"] }}.</b></span>
                        <span>{{ $answer["answer"] }}</span>
                    </p>
                @endif
            @endforeach
        @endforeach
        @csrf
        <x-input-error :messages="$errors->get('message')" class="mt-2" />
    </div>
</x-app-layout>