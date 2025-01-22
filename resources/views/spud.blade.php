<x-app-layout><!-- spud.blade.php -->
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        @if (isset($survey[0]))
            <form method="POST" action="">
                <input type="hidden" name="user_id" value="1">
                <input type="hidden" name="survey_id" value="{{ $survey[0]["id"] }}">
                <div>
                    <h1>{{ $survey[0]["name"] }}</h1>
                </div>
                @foreach ($survey[0]["question"] as $question)
                    <p>{{ $question["question_number"] }}. <b>{{ $question["question"] }}</b></p>
                    @foreach ($question["answer"] as $answer)
                        <p>
                            <input type="radio"  id="option{{ $question["question_number"] }}{{ $answer["placement"] }}" name="answer{{ $question["question_number"] }}" value="{{ $answer["placement"] }}">
                            <span><b>{{ $answer["placement"] }}.</b></span> </label>
                            <span>{{ $answer["answer"] }}</span>
                        </p>
                    @endforeach
                    
                @endforeach
            
                @csrf
                <x-input-error :messages="$errors->get('message')" class="mt-2" id="errorShow"/>
                <x-primary-button class="mt-4">{{ __('Judge me') }}</x-primary-button>
            </form>
        @else
            <p>Giant survey not found</p>
        @endif
    </div>
</x-app-layout>

<script>
    window.onload = function() {
        $("form").submit(function(e){
            if(validateform() === false) {
                e.preventDefault();
                alert('You missed (at least) one of the questions. Go back and check.')
            }
        });
    }
    function validateform()
    {
        if ($('input:radio:checked[name^="answer"]').length === ($('input:radio[name^="answer"]').length/4))
        {
            return true;
        } else {
            return false;
        }
    }
</script>