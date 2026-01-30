<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class ChatController extends Controller
{
    public function index(Request $request): Response
    {
        $messages = [];
        $isPro = false;
        
        if ($request->user()) {
            $messages = Message::with('product')
                ->where('user_id', $request->user()->id)
                ->orderBy('created_at', 'asc')
                ->get();
            
            $isPro = $request->user()->isPro();
        }

        return Inertia::render('Chat/Index', [
            'messages' => $messages,
            'isPro' => $isPro,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
        ]);

        // Проверка лимита сообщений для не-PRO пользователей
        if ($request->user()) {
            $userMessagesCount = Message::where('user_id', $request->user()->id)
                ->where('role', 'user')
                ->count();

            // Если не PRO и отправлено 3+ сообщения, блокируем
            if (!$request->user()->isPro() && $userMessagesCount >= 3) {
                return back()->withErrors([
                    'subscription' => 'Достигнут лимит бесплатных сообщений. Оформите PRO подписку для безлимитного доступа.',
                ]);
            }
        }

        // Сохранить сообщение пользователя
        $userMessage = Message::create([
            'user_id' => $request->user()?->id,
            'role' => 'user',
            'content' => $validated['content'],
        ]);

        // Генерация ответа ИИ (простая заглушка, можно интегрировать OpenAI API)
        $aiResponseData = $this->generateAIResponse($validated['content']);

        // Сохранить ответ ИИ
        Message::create([
            'user_id' => $request->user()?->id,
            'role' => 'assistant',
            'content' => $aiResponseData['content'],
            'product_id' => $aiResponseData['product_id'] ?? null,
        ]);

        return back();
    }

    public function clear(Request $request): RedirectResponse
    {
        if ($request->user()) {
            Message::where('user_id', $request->user()->id)->delete();
        }

        return back()->with('message', 'История чата очищена');
    }

    private function generateAIResponse(string $userMessage): array
    {
        // Простая логика ответов (заглушка)
        // В продакшене здесь должна быть интеграция с OpenAI API или другим ИИ-сервисом
        
        $lowercaseMessage = mb_strtolower($userMessage);

        // Приветствия
        if (preg_match('/привет|здравств|добрый день|добрый вечер|добрый утро|hi|hello/ui', $lowercaseMessage)) {
            return [
                'content' => "Здравствуйте, Александр! На основе ваших анализов я подготовил рекомендации. У вас дефицит Магния. Рекомендую добавить его в ваш план.",
                'product_id' => null,
            ];
        }

        // Вопросы о магнии
        if (preg_match('/магний|magnium|магний лучше/ui', $lowercaseMessage)) {
            $magnesiumProduct = Product::whereHas('nutrients', function ($query) {
                $query->where('slug', 'magnesium');
            })->where('name', 'like', '%Magnesium Glycinate%')->first();

            if (!$magnesiumProduct) {
                $magnesiumProduct = Product::whereHas('nutrients', function ($query) {
                    $query->where('slug', 'magnesium');
                })->first();
            }

            return [
                'content' => "Для сна и нервной системы лучше всего подходит Магний Глицинат. Он хорошо усваивается и не вызывает слабительного эффекта. Рекомендую принимать 400 мг за 1-2 часа до сна.",
                'product_id' => $magnesiumProduct?->id,
            ];
        }

        // Вопросы о витамине D
        if (preg_match('/витамин d|vitamin d|д3|d3/ui', $lowercaseMessage)) {
            return [
                'content' => "Витамин D3 критически важен для здоровья костей, иммунитета и настроения. Особенно важен в зимний период. Рекомендуемая доза: 1000-2000 МЕ для поддержания, до 5000 МЕ при дефиците. Принимать с жирной пищей для лучшего усвоения. Рекомендую проверить уровень в крови.",
                'product_id' => null,
            ];
        }

        // Вопросы о витамине C
        if (preg_match('/витамин c|vitamin c|аскорбин/ui', $lowercaseMessage)) {
            return [
                'content' => "Витамин C - мощный антиоксидант и иммуномодулятор. Укрепляет иммунитет, помогает усвоению железа, важен для здоровья кожи. Рекомендуемая доза: 75-90 мг для поддержания, до 1000 мг при простуде. Липосомальная форма обеспечивает максимальную биодоступность.",
                'product_id' => null,
            ];
        }

        // Вопросы об омега-3
        if (preg_match('/омега|omega|рыбий жир/ui', $lowercaseMessage)) {
            return [
                'content' => "Омега-3 жирные кислоты поддерживают здоровье сердца, мозга и сосудов. Снижают воспаление, улучшают память и концентрацию. Рекомендуемая доза EPA+DHA: 1000-2000 мг в день. Принимать во время еды. Лучшие источники: жирная рыба (лосось, сардины, скумбрия).",
                'product_id' => null,
            ];
        }

        // Вопросы о похудении
        if (preg_match('/похудеть|похудение|вес|сбросить/ui', $lowercaseMessage)) {
            return [
                'content' => "Для здорового похудения важен комплексный подход: дефицит калорий, физическая активность и поддержка организма. Могу порекомендовать: Омега-3 (улучшает метаболизм), Магний (снижает тягу к сладкому), Витамин D (помогает контролировать вес). Хотите персональный план?",
                'product_id' => null,
            ];
        }

        // Вопросы об иммунитете
        if (preg_match('/иммунитет|простуд|болею|защита/ui', $lowercaseMessage)) {
            return [
                'content' => "Для укрепления иммунитета рекомендую: Витамин C (1000 мг), Витамин D3 (2000-4000 МЕ), Цинк (15-30 мг), Омега-3. Также важны: качественный сон, снижение стресса, регулярная физическая активность. Хотите посмотреть наши протоколы для иммунитета?",
                'product_id' => null,
            ];
        }

        // Вопросы о сне
        if (preg_match('/сон|бессонниц|засну|спать/ui', $lowercaseMessage)) {
            return [
                'content' => "Для улучшения сна рекомендую Магний (400-500 мг за 1-2 часа до сна), Глицин, Мелатонин (при необходимости). Также важна гигиена сна: темнота, прохлада, отсутствие экранов за час до сна. Хотите персональные рекомендации?",
                'product_id' => null,
            ];
        }

        // Вопросы о стрессе
        if (preg_match('/стресс|тревож|нервы|успокоить/ui', $lowercaseMessage)) {
            return [
                'content' => "При стрессе помогают: Магний (снижает тревожность), Омега-3 (поддержка нервной системы), Витамины группы B, Ашвагандха, L-теанин. Рекомендую также практиковать медитацию и дыхательные упражнения. Могу подобрать протокол?",
                'product_id' => null,
            ];
        }

        // Вопросы о энергии
        if (preg_match('/энерги|усталост|бодрост|сил нет/ui', $lowercaseMessage)) {
            return [
                'content' => "Для повышения энергии важны: Витамины группы B (B12, B6), Железо (при дефиците), Коэнзим Q10, Магний. Также проверьте уровень витамина D и работу щитовидной железы. Хотите пройти тест и получить персональный план?",
                'product_id' => null,
            ];
        }

        // Благодарности
        if (preg_match('/спасибо|благодар|thanks|thank you/ui', $lowercaseMessage)) {
            return [
                'content' => "Пожалуйста! Рад помочь. Если возникнут еще вопросы - обращайтесь! 😊",
                'product_id' => null,
            ];
        }

        // Прощания
        if (preg_match('/пока|до свидания|bye|goodbye/ui', $lowercaseMessage)) {
            return [
                'content' => "До встречи! Заботьтесь о своем здоровье! 👋",
                'product_id' => null,
            ];
        }

        // Общие вопросы о здоровье
        if (preg_match('/здоровье|самочувств|что принимать/ui', $lowercaseMessage)) {
            return [
                'content' => "Для поддержания здоровья рекомендую базовый набор: Витамин D3 (2000 МЕ), Омега-3 (1000-2000 мг), Магний (400 мг), Витамин C (500-1000 мг). Это основа для большинства людей. Хотите персональный подбор на основе ваших целей?",
                'product_id' => null,
            ];
        }

        // Вопросы о спорте
        if (preg_match('/спорт|тренировк|мышц|восстановлени/ui', $lowercaseMessage)) {
            return [
                'content' => "Для спортсменов важны: Омега-3 (снижает воспаление), Магний (восстановление мышц), Витамин D, Цинк, Протеин, BCAA. После тренировки - быстрые углеводы + белок. Хотите посмотреть спортивные протоколы?",
                'product_id' => null,
            ];
        }

        // Дефолтный ответ
        return [
            'content' => "Спасибо за ваш вопрос! Я специализируюсь на добавках и витаминах. Могу помочь с:\n\n• Подбором витаминов и добавок\n• Информацией о нутриентах\n• Протоколами приема\n• Ответами на вопросы о здоровье\n\nЧто вас интересует? Могу рассказать о конкретном витамине, помочь выбрать добавки для ваших целей или ответить на вопросы о здоровье. 😊",
            'product_id' => null,
        ];
    }
}
