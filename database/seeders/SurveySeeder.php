<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Survey;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SurveySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $survey = Survey::create([
            'name' => 'G.I.A.N.T.'
        ]);

        $this->CreateQuestion($survey->id);

        
        // creating miscellaneous data
        $survey = Survey::create([
            'name' => 'S.T.E.A.L.'
        ]);

        $survey_id = $survey->id;

        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 1,
            'question' => "You’ve just arrived in a new town. You immediately:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "sigh in relief."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "strip off all clothes."
        ]);

        $survey = Survey::create([
            'name' => 'TestSurvey1'
        ]);

        $survey_id = $survey->id;

        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 1,
            'question' => "You’ve just arrived in a new town. You immediately:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "sigh in relief."
        ]);

        $survey = Survey::create([
            'name' => 'TestSurvey2'
        ]);

        $survey_id = $survey->id;

        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 1,
            'question' => "You’ve just arrived in a new town. You immediately:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "sigh in relief."
        ]);
    }

    private function CreateQuestion($survey_id)
    {
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 1,
            'question' => "You’ve just arrived in a new town. You immediately:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "sigh in relief."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "find the nearest tavern."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "strip down to your underwear."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "do all of the above, to start with."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 2,
            'question' => "Wizards are:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "snappy dressers."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "valuable allies."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "awful darn smart."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "cute on the end of a spear."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 3,
            'question' => "What’s the best way to test for trapdoors?"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "With eyes shut."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Make the half-ogre go first."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Jump up and down a lot."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Burn the place to the ground."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 4,
            'question' => "It’s late at night, the moon is full, and you notice that your partner is turning hairy. What do you do?"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Compliment him on his coiffure."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Whip out the scissors and wolvesbane."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Check your pack for doggie chow."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Join him."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 5,
            'question' => "A portable hole:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "a day keeps the ogre away."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "comes in handy in the king’s treasury."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "What?"
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "holds a lot of beer."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 6,
            'question' => "Given the choice, you’d rather have:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "lint-free chain mail."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "l,000,000 gold pieces."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "a chocolate-chip cookie."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "a sword and a major land war."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 7,
            'question' => "Describe a hill giant."
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "A large, smelly Muppet."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Big, hairy, ugly, and strong."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Your last blind date."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "All of the above."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 8,
            'question' => "You are in a cave when your torch goes out. You:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "scream."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "cannot see."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "hit your head."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "throw the torch away and continue on ahead."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 9,
            'question' => "Your deity tells you to walk on hot coals. You promptly:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "practice shouting Ouch! Ouch! Ouch!"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "get a new deity."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "invite your friends to a cook-out."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "attack him."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 10,
            'question' => "You find out that the ship you are on is manned by vicious, savage buccaneers. You:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "double-check the travel brochure."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "swim for shore."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "taunt them."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "join them."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 11,
            'question' => "What makes your mouth water?"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Vichyssoise."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "A leg of mutton and a jug of mead."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "A burger and fries."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "A dead brontosaurus."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 12,
            'question' => "What is a bard?"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "A sophisticated, wandering musician."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "My DM doesn’t allow them."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "A piece of lumber."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "The hair on your face"
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 13,
            'question' => "What scares you the most?"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Gross, icky, crawly things."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "A tribe of bloodthirsty primitives on your doorstep."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "An umber hulk in leotards."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Mom."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 14,
            'question' => "Which would you take as your share of the loot?"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Gems and jewelry."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "A treasure map."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "A wooden nickel."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "The loot."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 15,
            'question' => "Someone in your party is a thief. It’s probably:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "that mysterious, cloaked stranger."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "the dwarf with his hand in your pocket."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "your horse."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "all of the above."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 16,
            'question' => "You are trapped by a cave-in. You immediately:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "scream again."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "try to dig your way out."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "choose the best position to be found in."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "kill the fool who knocked over the support beam."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 17,
            'question' => "Your favorite choice for a pet would be:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "a gerbil."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "a war dog."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "a dung beetle."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "a mammoth."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 18,
            'question' => "How can you detect for evil alignment among your henchmen?"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Look for bad penmanship."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Cast a spell."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Flip a coin."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Use torture"
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 19,
            'question' => "What is the first thing you should say when you spot a bugbear?"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "So, how does my leg taste?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Don’t come any closer! I’ve got a sword!"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Nice ears."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Yo! Ugly! Let’s party!"
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 20,
            'question' => "If there’s anything you hate, it’s:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "mismatched armor."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "being drawn and quartered."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "the letter c"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "not got long to live."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 21,
            'question' => "Witches:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "make great gingerbread."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "aren’t allowed in my DM’s campaign, either."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Where?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "don’t wear underwear."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 22,
            'question' => "There’s nothing more exciting than:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "the full moon at midnight."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "the thrill of victory."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "answering this question."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "hand-to-hand combat with a thousand cannibals."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 23,
            'question' => "What heals all wounds?"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Thyme."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Time."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Tyme."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "A week in a harem."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 24,
            'question' => "Select a title for yourself."
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Gerard the Thoughtful."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Lars the Mighty."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Fred."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "The Terror of Morovia."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 25,
            'question' => "Keep an eye on your fellow traveler. He might be:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "a barbarian."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "a thief."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "a Democrat."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Demogorgon."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 26,
            'question' => "A princess is trapped in a dragon’s cave. You should:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "ask someone to help her out."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "rescue the princess."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "rescue the dragon."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "rob them both."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 27,
            'question' => "What’s the most important thing about making camp?"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Keep the marshmallows in a clean, dry place."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Keep the fire low and post guards."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Have appropriate party games."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Have the others do all the work."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 28,
            'question' => "The best kind of partner is one with:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "a warm personality."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "a good sword-arm."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "a game of checkers."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "a keg of ale."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 29,
            'question' => "If you had to choose one of four doors before you, which would it be?"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "The door out."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "The treasure-room door."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "That one."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "The booby-trapped door."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 30,
            'question' => "In matters of life and death, you should:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "choose life."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "avoid death."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "dress warmly."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "loot and kill and pillage and burn."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 31,
            'question' => "You find the thief who stole your horse, money bag, and provisions. You then:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "count from 1 to 10 before speaking."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "demand your belongings back, or else."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "give him the rest of your things."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "turn him into lasagne."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 32,
            'question' => "Before you`d ever abandon your friends, you’d rather:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "kiss a goat."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "slap a sunburned frost giant on the back."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "get permission first."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "get all of their money first."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 33,
            'question' => "`Halt!` means:"
            ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Surrender!."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Stop!."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Hello!."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Attack!."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 34,
            'question' => "If asked what your price is for a dirty adventuring job, what do you say?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Lunch at the Bulette Cafe."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "The going rate."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "I`ll pay anything!"
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "How much have you got? Your family, then. How much have they got? Mmm. Got any sisters?"
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 35,
            'question' => "You find yourself alone and unarmed in a cave with 100 hungry carnivorous apes. What is your next move?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Hide."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Hide."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Hide."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Fight."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 36,
            'question' => "You must never forget:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "to clean up afterward."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "your spells."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "the. . . the, uh . . . uh . . ."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "to check for treasure."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 37,
            'question' => "The best way to handle a poisonous spider is:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "from afar."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "with a glove."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "by blackmail."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "with a hammer of thunderbolts."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 38,
            'question' => "An ogre invites you to dinner. You should:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "check his references."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "decline."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "accept."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "show up wearing your best ogre-slayer."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 39,
            'question' => "You find a dwarf chained in a cell. He says that he’ll lead you to lots of treasure if you release him. You should:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "think about it."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "insist that he reveal the whereabouts of the treasure first."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "attack."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "release him."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 40,
            'question' => "There is a disguised dragon in the room. It must be:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "the terrier in love with your leg."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "the cow breathing fire."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "disguised."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "ready to die."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 41,
            'question' => "Your castle has been overrun by hobgoblins. You.ve been fighting and running from them all day, and have finally managed to hide from them. Then, your henchman knocks over a vase. You then:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "soil your pants."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "grit your teeth and ready your weapon."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "fix the vase."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "throw the henchman out into the hall."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 42,
            'question' => "You are trapped in a 10. × 10. room, and the walls are closing in. What do you do?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Use a dagger to jam a wall."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Leave."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Yell for help."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Wait for the hangover to pass."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 43,
            'question' => "What’s the best way to catch a golem?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Set out a saucer of milk."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Dig a humongously deep pit."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Is that a disease?"
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Wrestle him down and hog-tie him."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 44,
            'question' => "What’s a good sign that you.ve had too much to drink?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "The room is spinning."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "A wench is leaving the room with your money and your clothes, and you are smiling."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "You.re out of milk."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Your boots are covered with your dinner."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 45,
            'question' => "What’s a druid good for?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Flower arrangments."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Nature spells."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Beats me."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Calling forest creatures for target practice."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 46,
            'question' => "If you were told that a treasure lay in a hole in the wall, would you stick your hand inside?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "No."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Maybe."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Inside what?"
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Yes."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 47,
            'question' => "How strong are you?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Not very."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Above average."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Not very; just had a bath."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Damn strong."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 48,
            'question' => "Do you think there should be rights for orcs?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Yes."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "No."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Maybe."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Sure: rights, lefts, right crosses, left jabs, right uppercuts, etc."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 49,
            'question' => "Describe a daring deed."
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "Inviting a goblin to a Tupperware party."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "Facing a tribal chieftain in single combat."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "Housebreaking a hell hound."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Leaping off a burning battlement into a crocodile-infested moat in front of an army of orcish archers."
        ]);
        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 50,
            'question' => "What is the best thing you can say about skeletons?"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "They make great tap dancers."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "They don.t have many hit points."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => "They don.t eat much."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => "Some of my best friends are skeletons – now"
        ]);
    }
}
