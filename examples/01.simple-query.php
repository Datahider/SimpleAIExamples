<?php

use losthost\SimpleAI\SimpleAIAgent;

require '../vendor/autoload.php';
require '../etc/config.php'; // see ../etc/config.example.php

echo SimpleAIAgent::build()
        ->setProvider('openai', OPENAI_API_KEY)
        ->setModel('gpt-4o')
        -> ask('Проверка работы OpenAI API. Если работает, скажи "Работает". Больше никаких комментариев.')
        ->asString();
        