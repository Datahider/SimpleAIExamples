<?php

use losthost\SimpleAI\SimpleAIAgent;

require '../vendor/autoload.php';
require '../etc/config.php'; // see ../etc/config.example.php

echo SimpleAIAgent::build()
        ->setProvider('openai', OPENAI_API_KEY)
        ->setModel('gpt-4o')
        ->ask('Проверка работы API. Если работает, скажи "Всё работает" и представься. Больше никаких комментариев.')
        ->asString();

echo "\n\n";

$agent = SimpleAIAgent::build()
        ->setProvider('deepseek', DEEPSEEK_API_KEY)
        ->setModel('deepseek-chat');

echo $agent->ask('Проверка работы API. Если работает, скажи "Всё работает" и представься. Больше никаких комментариев.')->asString();
echo "\n";
$agent->setTimeout(120);
echo $agent->ask('Назови столицу Великобритании. Дай развернутый ответ без форматирования Markdown.')->asString();        
        