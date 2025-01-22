<x-app-layout><!-- spud_result.blade.php -->
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <div class="font-extrabold">
            Your {{ $survey[0]["name"] }} results
        </div>
        <br />
        @foreach ($survey[0]["question"] as $question)
            <p><span class="underline">{{ $question["question_number"] }}</span>. <b>{{ $question["question"] }}</b></p>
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
        @if(isset($testResult))
        <br />
        <div class="font-extrabold">
            <p>Evaluation:</p>
        </div>
        <br />
        <div class="font-extrabold">
            <p>{{ $testResult }}</p>
        </div>
        <br />
        <br />
        @endif
        
        @csrf
        <x-input-error :messages="$errors->get('message')" class="mt-2" />
    </div>
</x-app-layout>