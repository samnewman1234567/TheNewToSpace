<?php

namespace App\Http\Livewire;

use Gemini;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class CosmosTravelAssistant extends Component
{
  public $destination = '';
    public $result = '';
    public $loading = false;

    protected $rules = [
        'destination' => 'required|min:3|max:50',
    ];



  

public function askGemini()
{
    $userId = auth()->id() ?? request()->ip();
    $minKey = 'gemini-min:' . $userId;
    $dayKey = 'gemini-day:' . $userId;

    // // 2. حماية الدقيقة (المنع من السبام)
    if(RateLimiter::tooManyAttempts($minKey, 2)) {
        $seconds = RateLimiter::availableIn($minKey);
        $this->result = "🚀 **Recalibrating, Explorer!** \n\n Nova needs **{$seconds}s** to cool down its engines.";
        return;
    }

    // 3. حماية الميزانية (حصّة يومية - 20 طلب مثلاً)
    if(RateLimiter::tooManyAttempts($dayKey, 20)) {
        $this->result = "🛡️ **Daily Limit Reached!** \n\n You've used your 20 jumps for today. Come back tomorrow for more cosmic exploration!";
        return;
    }

    // 4. إذا اجتاز الشروط
    $this->validate(['destination' => 'required|min:3']);


    // تسجيل "ضربة" في محدد الدقيقة ومحدد اليوم
    RateLimiter::hit($minKey, 60);   // تنتهي بعد دقيقة
    RateLimiter::hit($dayKey, 86400);  // تنتهي بعد 24 ساعة





    try {
        $apiKey = env('GEMINI_API_KEY');
        
        $refinedPrompt = "
            Your name is 'Nova', an elite AI world-travel consultant.
            Instruction:
            1. Start your response with a very short, high-impact greeting: 'Nova here, scanning the coordinates for [Destination]...'
            2. Create a high-impact travel guide for: '{$this->destination}'.
            Structure the response using Markdown with these exact sections:
            1. **The Vibe**: A poetic yet concise description of the place.
            2. **Exploration Points**: 3 specific hidden gems.
            3. **The Adventurer's Challenge**: One daring activity.
            4. **Cosmos Outlook**: Best spot for stargazing.
            5. **Survival Pro-Tip**: One secret only locals know.
            Tone: Inspiring, futuristic, and professional. Use emojis. Language: English.
        ";

        $url = "https://generativelanguage.googleapis.com/v1/models/gemini-2.5-flash:generateContent?key={$apiKey}";
        $isLocal = app()->environment('local');

        $response = Http::when($isLocal, function ($request) {
                return $request->withoutVerifying();
            })
            ->timeout(30)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post($url, [
                'contents' => [['parts' => [['text' => $refinedPrompt]]]]
            ]);

        if ($response->successful()) {
            $data = $response->json();
            $this->result = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'No content generated.';
        } else {
            $statusCode = $response->status();
            if($statusCode === 429) {
                $this->result = "🚀 **Nova is resting!** \n\n We've reached our daily cosmic limit. Please try again later!";
            } elseif ($statusCode === 500) {
                $this->result = "🌌 **Cosmic Interference.** \n\n Server busy, try in a minute!";
            } else {
                $this->result = "**Signal Lost.** \n\n Please check your connection.";
            }
        }

    } catch (\Exception $e) {
        $this->result = "System Error: " . $e->getMessage();
    }

    $this->loading = false;
}


    public function render()
    {
        return view('livewire.cosmos-travel-assistant');
    }
}
