<?php

namespace App\Traits;

trait Common
{
    public function evaluateResult($evaluation) 
    {
        $result = '';
        switch($evaluation) {
            case 'D':
                $result = "Well, it appears that you have probably done more than your share of adventuring, and there's not much more we can add to your training. In fact, if you have some free time, we'd like you to join our teaching staff. Sure, others may call you a bloodthirsty maniac, but hey, who cares? We'll give you a portable hole full of beer and a major land war. Where can you beat that? You're darn right.";
                break;
            case 'C':
                $result = "My, my. We are having a rough day, aren't we? This exam was probably tiring, but take a few minutes to rest and relax. When you're feeling better, take out all of your money and mail it to us, right away. That's right: every copper piece.  Good, good. We're proud of you.";
                break;
            case 'B':
                $result = "You're probably referred to as `dependable`, `practical`, `an OK guy`, etc. There is not much wrong with you, and you should do well in the adventuring life. We recommend that you take our accelerated S.P.U.D. program.";
                break;
            default:
                $result = "You're perhaps a little too civilized for most adventuring groups, but not beyond hope. You are certainly in need of personality development before being considered ready for any serious under-taking. Practice going without bathing for short periods of time, grimacing in a mirror, and not fainting at the sight of blood.";
                break;
        }
        return $result;
    }
}
