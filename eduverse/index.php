<?php
/* ==========================================================
   EduVerse — Вселенная Английского
   Полный одностраничный PHP-сайт (HTML + CSS + JS)
   Часть 1: структура, навигация, оформление
   ========================================================== */
mb_internal_encoding("UTF-8");
session_start();
header_remove("X-Powered-By");  


/* ==========================================================
   Часть 2 — контент EduVerse: 15 уроков и тесты
   ========================================================== */
$LESSONS = [
  [
          "theory"=>"
        <p>Present Simple используется для постоянных действий, расписаний и фактов…</p>
        <p><b>Grammar Focus:</b> для he/she/it добавляем -s/-es (do → does, go → goes). С наречиями частотности 
        (<em>always, usually, often, sometimes, never</em>) ставим их перед смысловым глаголом: <em>I often read</em>, 
        но после <em>am/is/are</em>: <em>She is often late</em>.</p>
        <p><b>Common mistakes:</b> не забывай -s у третьего лица; в вопросах/отрицаниях глагол возвращается в V1: 
        <em>Does she like…?</em>, <em>He doesn’t play</em>.</p>",
      "examples"=>[
        "I work every day.",
        "She lives in London.",
        "The train leaves at 8 am.",
        "They usually have lunch at 1 pm.",
        "Water boils at 100°C."
      ],
    "quiz"=>[],
    "flash"=>[],
    "links"=>[
    ["title"=>"YouTube поиск: Present Simple (RU/EN)", "url"=>"https://www.youtube.com/results?search_query=present+simple+explained"],
    ["title"=>"BBC Learning English — Present Simple", "url"=>"https://www.youtube.com/results?search_query=bbc+learning+english+present+simple"],
    ["title"=>"Oxford Online English — Present Simple", "url"=>"https://www.youtube.com/results?search_query=oxford+online+english+present+simple"]
  ],
    
  ],

  [
        "theory"=>"
      <p>Present Continuous описывает действие, происходящее сейчас или временный процесс…</p>
      <p><b>Usage notes:</b> с динамическими глаголами (work, play, study) — ок; 
      со статичными (know, believe, love) — обычно нельзя: говорим <em>I know</em>, не <em>I am knowing</em>.</p>
      <p><b>Signal words:</b> now, at the moment, currently, this week. 
      Временные ситуации: <em>I’m staying with friends this month</em>.</p>",
    "examples"=>[
      "I’m reading a book now.",
      "She’s working this week.",
      "They are playing football.",
      "He is studying for exams at the moment.",
      "We are looking for a new flat."
    ],
    "quiz"=>[],
    "flash"=>[],
    "links"=>[
    ["title"=>"Поиск: Present Continuous", "url"=>"https://www.youtube.com/results?search_query=present+continuous+explained"],
    ["title"=>"BBC Learning English — Continuous", "url"=>"https://www.youtube.com/results?search_query=bbc+present+continuous"]
  ],
  ],

  [
        "theory"=>"
      <p>Past Simple — завершённые действия в конкретном прошлом (yesterday, last year, in 2010)…</p>
      <p><b>Form:</b> правильные глаголы +ed; неправильные — форма V2 (went, saw, did). 
      Вопрос/отрицание — <em>did</em> + V1: <em>Did you see…?</em>, <em>didn’t go</em>.</p>
      <p><b>Common mistakes:</b> не ставь -ed после did: <em>didn’t went</em> →  <em>didn’t go</em>.</p>",
    "examples"=>[
      "I visited London last year.",
      "She went home at 7 pm.",
      "They didn’t watch the show.",
      "We met at the station.",
      "He bought a new laptop yesterday."
    ],
    "quiz"=>[],
    "flash"=>[],
    "links"=>[
    ["title"=>"Поиск: Past Simple", "url"=>"https://www.youtube.com/results?search_query=past+simple+explained"],
    ["title"=>"Oxford Online English — Past Simple", "url"=>"https://www.youtube.com/results?search_query=oxford+past+simple"]
  ],
  ],

  [
  "id"=>"lesson4",
  "title"=>"Present Perfect",
  "level"=>"Pre-Intermediate",
  "theory"=>"
    <p>Present Perfect связывает прошлый опыт с текущим результатом: <b>have/has + V3</b>. 
    Используем с <em>ever, never, already, yet, just</em> и при неопределённом времени: <em>I've seen it</em>.</p>
    <p><b>Отличие от Past Simple:</b> результат важен сейчас — Present Perfect (<em>I have lost my keys</em>), 
    конкретное время в прошлом — Past Simple (<em>I lost my keys yesterday</em>).</p>
    <p><b>Ошибки:</b> после <em>have/has</em> нужна именно третья форма (V3): <em>see → seen, do → done</em>.</p>",
  "examples"=>[
    "I have already finished the task.",
    "She has never been to Japan.",
    "Have you seen this film yet?",
    "We have lived here since 2019.",
    "He has just left."
  ],
  "links"=>[
    ["title"=>"Поиск: Present Perfect", "url"=>"https://www.youtube.com/results?search_query=present+perfect+explained"],
    ["title"=>"BBC: Present Perfect", "url"=>"https://www.youtube.com/results?search_query=bbc+present+perfect"]
  ],
  "quiz"=>[
    ["q"=>"I ___ (finish) my homework already.","options"=>["have finished","finished","has finished"],"a"=>0],
    ["q"=>"She ___ never ___ (be) to Italy.","options"=>["has / been","have / been","has / be"],"a"=>0],
    ["q"=>"___ you ever ___ (try) sushi?","options"=>["Do / try","Have / tried","Did / try"],"a"=>1],
    ["q"=>"We ___ (not see) him yet.","options"=>["have not seen","did not see","has not seen"],"a"=>0],
    ["q"=>"He ___ just ___ (leave).","options"=>["has / left","have / left","has / leave"],"a"=>0],
    ["q"=>"They ___ (live) here since 2019.","options"=>["have lived","lived","has lived"],"a"=>0],
    ["q"=>"How long ___ you ___ (know) her?","options"=>["do / know","have / known","did / know"],"a"=>1],
    ["q"=>"I ___ never ___ (see) such a view.","options"=>["have / saw","have / seen","has / seen"],"a"=>1],
    ["q"=>"She ___ (not finish) the book yet.","options"=>["hasn’t finished","didn’t finished","not finished"],"a"=>0],
    ["q"=>"We ___ just ___ (arrive).","options"=>["have / arrived","has / arrived","did / arrive"],"a"=>0],
    ["q"=>"___ he ___ (visit) London before?","options"=>["Has / visited","Did / visited","Have / visited"],"a"=>0],
    ["q"=>"I ___ (break) my phone!","options"=>["have broken","broke","has broken"],"a"=>0],
    ["q"=>"She ___ (be) my friend for years.","options"=>["has been","have been","was"],"a"=>0],
    ["q"=>"We ___ (not decide) yet.","options"=>["have not decided","did not decided","has not decide"],"a"=>0],
    ["q"=>"They ___ (move) recently.","options"=>["have moved","moved","has moved"],"a"=>0]
  ],
  "flash"=>[
    ["term"=>"already","translation"=>"уже","context"=>"already done"],
    ["term"=>"yet","translation"=>"ещё / уже (вопр./отриц.)","context"=>"not yet"],
    ["term"=>"since / for","translation"=>"с / в течение","context"=>"since 2020 / for two years"]
  ]
],

[
  "id"=>"lesson5",
  "title"=>"Past Continuous",
  "level"=>"Pre-Intermediate",
  "theory"=>"
    <p><b>was/were + V-ing</b> описывает длительное действие в конкретный момент прошлого или фон для другого действия: 
    <em>I was cooking when he arrived</em>.</p>
    <p>Параллельные действия: <em>While I was studying, they were playing</em>. 
    Слова-маркеры: <em>while, when, at 5 pm</em>.</p>",
  "examples"=>[
    "I was reading at 6 pm.",
    "They were playing while it was raining.",
    "She was cooking when I called.",
    "We were driving home at 7.",
    "What were you doing at 9?"
  ],
  "links"=>[
    ["title"=>"Поиск: Past Continuous", "url"=>"https://www.youtube.com/results?search_query=past+continuous+explained"]
  ],
  "quiz"=>[
    ["q"=>"I ___ (watch) TV when you called.","options"=>["was watching","watched","were watching"],"a"=>0],
    ["q"=>"They ___ (play) football at 5 pm.","options"=>["were playing","played","was playing"],"a"=>0],
    ["q"=>"She ___ (not sleep) when I came.","options"=>["wasn’t sleeping","didn’t sleep","not sleeping"],"a"=>0],
    ["q"=>"While I ___ (study), mom was cooking.","options"=>["was studying","studied","am studying"],"a"=>0],
    ["q"=>"It ___ (rain) when we left.","options"=>["was raining","rained","were raining"],"a"=>0],
    ["q"=>"He ___ (drive) home at 7.","options"=>["was driving","drove","were driving"],"a"=>0],
    ["q"=>"What ___ you ___ (do) at 9?","options"=>["did / do","were / doing","was / doing"],"a"=>1],
    ["q"=>"We ___ (not watch) the match then.","options"=>["weren’t watching","didn’t watch","not watching"],"a"=>0],
    ["q"=>"She ___ (talk) on the phone while walking.","options"=>["was talking","talked","were talking"],"a"=>0],
    ["q"=>"They ___ (have) dinner when I arrived.","options"=>["were having","had","was having"],"a"=>0],
    ["q"=>"I ___ (read) and he ___ (write).","options"=>["was reading / was writing","read / wrote","were reading / was writing"],"a"=>0],
    ["q"=>"The kids ___ (not play) outside.","options"=>["weren’t playing","didn’t played","wasn’t playing"],"a"=>0],
    ["q"=>"What ___ (happen) when the lights went out?","options"=>["was happening","happened","were happening"],"a"=>0],
    ["q"=>"She ___ (wear) a red dress.","options"=>["was wearing","wore","wears"],"a"=>0],
    ["q"=>"They ___ (wait) for us.","options"=>["were waiting","waited","was waiting"],"a"=>0]
  ],
  "flash"=>[
    ["term"=>"while","translation"=>"в то время как","context"=>"while I was working"],
    ["term"=>"when","translation"=>"когда","context"=>"when he arrived"],
    ["term"=>"at that time","translation"=>"в то время","context"=>"at that time"]
  ]
],

[
  "id"=>"lesson6",
  "title"=>"Future: will & going to",
  "level"=>"Pre-Intermediate",
  "theory"=>"
    <p><b>Will</b> — спонтанные решения, обещания, мнения (<em>I’ll help</em>). 
    <b>Be going to</b> — планы/намерения и очевидные предсказания (<em>It’s going to rain</em>).</p>
    <p>Расписания — Present Simple: <em>The train leaves at 8</em>. Договорённости — Present Continuous: <em>We are meeting at 6</em>.</p>",
  "examples"=>[
    "I’ll help you.",
    "They’re going to travel next month.",
    "The meeting starts at 10.",
    "Look! She’s going to win.",
    "We are meeting at 6."
  ],
  "links"=>[
    ["title"=>"Will vs Going to (поиск)", "url"=>"https://www.youtube.com/results?search_query=will+vs+going+to+explained"]
  ],
  "quiz"=>[
    ["q"=>"It looks dark. It ___ (rain).","options"=>["will rain","is going to rain","rains"],"a"=>1],
    ["q"=>"I forgot! I ___ (call) him now.","options"=>["am going to call","will call","call"],"a"=>1],
    ["q"=>"We ___ (travel) next month (plan).","options"=>["are going to travel","will travel","travel"],"a"=>0],
    ["q"=>"I promise I ___ (help) you.","options"=>["am going to help","will help","help"],"a"=>1],
    ["q"=>"The train ___ at 8 am (timetable).","options"=>["leaves","will leave","is leaving"],"a"=>0],
    ["q"=>"Look at her. She ___ (win).","options"=>["is going to win","will win","wins"],"a"=>0],
    ["q"=>"I think it ___ (be) cold tomorrow.","options"=>["is going to be","will be","is being"],"a"=>1],
    ["q"=>"We ___ (meet) at 6. It’s fixed.","options"=>["meet","are meeting","will meet"],"a"=>1],
    ["q"=>"He ___ (not come) tonight (decision now).","options"=>["doesn’t come","isn’t coming","won’t come"],"a"=>2],
    ["q"=>"I ___ (study) harder this year (intention).","options"=>["am going to study","will study","study"],"a"=>0],
    ["q"=>"Be careful! You ___ (fall).","options"=>["will fall","are going to fall","fall"],"a"=>1],
    ["q"=>"Okay, I ___ (take) the blue one (now).","options"=>["am going to take","take","will take"],"a"=>2],
    ["q"=>"Our flight ___ (depart) at 9 (schedule).","options"=>["departs","will depart","is departing"],"a"=>0],
    ["q"=>"She ___ (not pass) — she hasn’t prepared.","options"=>["won’t pass","isn’t passing","doesn’t pass"],"a"=>0],
    ["q"=>"We ___ (have) a party tonight (arrangement).","options"=>["have","are having","will have"],"a"=>1]
  ],
  "flash"=>[
    ["term"=>"intention","translation"=>"намерение","context"=>"my intention"],
    ["term"=>"arrangement","translation"=>"договорённость","context"=>"meeting arrangements"],
    ["term"=>"prediction","translation"=>"прогноз","context"=>"make a prediction"]
  ]
],

[
  "id"=>"lesson7",
  "title"=>"Modal Verbs",
  "level"=>"Intermediate",
  "theory"=>"
    <p>Модальные глаголы выражают возможность, разрешение, обязанность, совет, вероятность. 
    После модального глагола — инфинитив без <em>to</em> (кроме <em>ought to</em>): <em>She can swim</em>.</p>
    <p><b>Различия:</b> <em>must</em> — внутренняя обязанность/логический вывод; <em>have to</em> — внешнее правило. 
    <em>should</em> — совет; <em>may/might</em> — вероятность; <em>could</em> — вежливая просьба/прошлая способность.</p>",
  "examples"=>[
    "You should see a doctor.",
    "She must be at home now.",
    "May I open the window?",
    "You mustn’t smoke here.",
    "Could you help me?"
  ],
  "links"=>[
    ["title"=>"Modal Verbs (поиск)", "url"=>"https://www.youtube.com/results?search_query=modal+verbs+can+could+must+should+may+might"]
  ],
  "quiz"=>[
    ["q"=>"You ___ (ask) for help — it’s okay.","options"=>["may","must","should"],"a"=>0],
    ["q"=>"He ___ (not) come; he is ill (probability).","options"=>["mustn’t","may not","shouldn’t"],"a"=>1],
    ["q"=>"You ___ (wear) a helmet (obligation).","options"=>["must","should","may"],"a"=>0],
    ["q"=>"I ___ (play) the piano when I was five.","options"=>["could","can","may"],"a"=>0],
    ["q"=>"You ___ (not smoke) here (rule).","options"=>["mustn’t","shouldn’t","may not"],"a"=>0],
    ["q"=>"___ you pass me the salt (polite)?","options"=>["Must","Could","Should"],"a"=>1],
    ["q"=>"It ___ (be) true — I’m not sure.","options"=>["must","may","should"],"a"=>1],
    ["q"=>"You ___ (see) this film — it’s great (advice).","options"=>["must","should","may"],"a"=>1],
    ["q"=>"I ___ (go) now — it’s late (decision).","options"=>["should","may","must"],"a"=>2],
    ["q"=>"Students ___ (bring) laptops if they want (permission).","options"=>["may","must","should"],"a"=>0],
    ["q"=>"He ___ (be) at work; lights are on (deduction).","options"=>["must","may","should"],"a"=>0],
    ["q"=>"We ___ (not be) late (strong advice).","options"=>["may not","shouldn’t","mustn’t"],"a"=>2],
    ["q"=>"___ I sit here?","options"=>["Must","May","Should"],"a"=>1],
    ["q"=>"You ___ (practice) more to improve.","options"=>["should","must","may"],"a"=>0],
    ["q"=>"It ___ (rain) later — take an umbrella.","options"=>["might","must","should"],"a"=>0]
  ],
  "flash"=>[
    ["term"=>"obligation","translation"=>"обязанность","context"=>"moral obligation"],
    ["term"=>"permission","translation"=>"разрешение","context"=>"ask for permission"],
    ["term"=>"deduction","translation"=>"логический вывод","context"=>"strong deduction"]
  ]
],

[
  "id"=>"lesson8",
  "title"=>"Passive Voice (Present & Past)",
  "level"=>"Intermediate",
  "theory"=>"
    <p>Пассив используется, когда важен объект/результат, а не исполнитель: <b>be + V3</b>. 
    <em>The bridge was built in 2010</em>. Добавить исполнителя можно через <em>by</em>.</p>
    <p>Времена: <em>am/is/are + V3</em> (Present), <em>was/were + V3</em> (Past). 
    Пассив часто в научных/официальных текстах и заголовках.</p>",
  "examples"=>[
    "English is spoken worldwide.",
    "The book was written by Orwell.",
    "The windows are cleaned every week."
  ],
  "links"=>[
    ["title"=>"Passive Voice (поиск)", "url"=>"https://www.youtube.com/results?search_query=passive+voice+explained"]
  ],
  "quiz"=>[
    ["q"=>"This house ___ (build) in 1990.","options"=>["was built","is built","built"],"a"=>0],
    ["q"=>"The letters ___ (send) every day.","options"=>["are sent","were sent","sent"],"a"=>0],
    ["q"=>"The film ___ (direct) by Nolan.","options"=>["was directed","is directing","directed"],"a"=>0],
    ["q"=>"Tea ___ (grow) in India.","options"=>["is grown","was grown","grows"],"a"=>0],
    ["q"=>"The tasks ___ (already complete).","options"=>["are already completed","already completed","were already complete"],"a"=>0],
    ["q"=>"A new road ___ (build) now.","options"=>["is being built","was built","is built"],"a"=>0],
    ["q"=>"Our car ___ (repair) yesterday.","options"=>["was repaired","is repaired","repaired"],"a"=>0],
    ["q"=>"Mistakes ___ (make) sometimes.","options"=>["are made","were made","made"],"a"=>0],
    ["q"=>"This office ___ (clean) last night.","options"=>["was cleaned","is cleaned","cleaned"],"a"=>0],
    ["q"=>"Spanish ___ (speak) here.","options"=>["is spoken","was spoken","speaks"],"a"=>0],
    ["q"=>"The project ___ (finish) next week.","options"=>["will be finished","is finished","finishes"],"a"=>0],
    ["q"=>"The report ___ (write) by her.","options"=>["was written","is written","wrote"],"a"=>0],
    ["q"=>"The bridge ___ (build) now.","options"=>["is being built","was being built","builds"],"a"=>0],
    ["q"=>"The menu ___ (update) every month.","options"=>["is updated","was updated","updates"],"a"=>0],
    ["q"=>"Coffee ___ (serve) hot.","options"=>["is served","was served","serves"],"a"=>0]
  ],
  "flash"=>[
    ["term"=>"by","translation"=>"кем/чем (исполнитель)","context"=>"built by engineers"],
    ["term"=>"is/was being","translation"=>"процесс в пассиве","context"=>"is being built"],
    ["term"=>"V3","translation"=>"третья форма глагола","context"=>"written, seen, done"]
  ]
],

[
  "id"=>"lesson9",
  "title"=>"Articles (a/an, the, zero)",
  "level"=>"Intermediate",
  "theory"=>"
    <p><b>a/an</b> — впервые упоминаем что-то одно/любой экземпляр: <em>I saw a dog</em>. 
    <b>the</b> — конкретный/известный: <em>the dog we talked about</em>. 
    <b>Без артикля</b> — мн. число/неисчисл. в общем смысле: <em>Dogs are friendly. Milk is healthy</em>.</p>
    <p><b>Английские привычки:</b> <em>go to school/work (без the)</em>, но <em>go to the cinema</em>; 
    страны без артикля (<em>France</em>), но с группами: <em>the USA, the Netherlands</em>.</p>",
  "examples"=>[
    "I bought a book. The book is interesting.",
    "Milk is good for you.",
    "She goes to school by bus."
  ],
  "links"=>[
    ["title"=>"Articles a/an/the (поиск)", "url"=>"https://www.youtube.com/results?search_query=english+articles+a+an+the+explained"]
  ],
  "quiz"=>[
    ["q"=>"I saw ___ cat. ___ cat was black.","options"=>["a / The","the / A","a / A"],"a"=>0],
    ["q"=>"___ milk is in the fridge.","options"=>["The","—","A"],"a"=>1],
    ["q"=>"He went to ___ school.","options"=>["the","—","a"],"a"=>1],
    ["q"=>"She is ___ engineer.","options"=>["an","a","the"],"a"=>0],
    ["q"=>"We visited ___ Netherlands.","options"=>["—","a","the"],"a"=>2],
    ["q"=>"___ sun is bright today.","options"=>["A","The","—"],"a"=>1],
    ["q"=>"I need ___ information.","options"=>["an","—","the"],"a"=>1],
    ["q"=>"I bought ___ umbrella.","options"=>["a","the","—"],"a"=>0],
    ["q"=>"___ dogs are friendly animals.","options"=>["A","The","—"],"a"=>2],
    ["q"=>"He is at ___ work now.","options"=>["the","—","a"],"a"=>1],
    ["q"=>"We’re going to ___ cinema.","options"=>["the","—","a"],"a"=>0],
    ["q"=>"___ Everest is the highest mountain.","options"=>["The","—","A"],"a"=>0],
    ["q"=>"___ water is essential.","options"=>["A","The","—"],"a"=>2],
    ["q"=>"This is ___ best day.","options"=>["the","a","—"],"a"=>0],
    ["q"=>"I saw ___ interesting video.","options"=>["an","the","—"],"a"=>0]
  ],
  "flash"=>[
    ["term"=>"definite","translation"=>"определённый","context"=>"the"],
    ["term"=>"indefinite","translation"=>"неопределённый","context"=>"a/an"],
    ["term"=>"zero article","translation"=>"нулевой артикль","context"=>"plural/uncountable general"]
  ]
  ],


[
  "id"=>"lesson10",
  "title"=>"Conditionals (0–2)",
  "level"=>"Upper-Intermediate",
  "theory"=>"
    <p><b>Zero:</b> факты/законы: <em>If + Present, Present</em>. 
    <b>First:</b> реальные будущие условия: <em>If + Present, will + V</em>. 
    <b>Second:</b> маловероятные/воображаемые: <em>If + Past, would + V</em>.</p>
    <p>Ноль: <em>If you heat ice, it melts</em>. Первый: <em>If it rains, we’ll stay</em>. 
    Второй: <em>If I were you, I’d…</em> (формальное <em>were</em> со всеми лицами).</p>",
  "examples"=>[
    "If you heat water, it boils.",
    "If I have time, I’ll call you.",
    "If I were rich, I would travel the world."
  ],
  "links"=>[
    ["title"=>"Conditionals 0–2 (поиск)", "url"=>"https://www.youtube.com/results?search_query=conditionals+0+1+2+explained"]
  ],
  "quiz"=>[
    ["q"=>"If you heat ice, it ___ .","options"=>["melts","will melt","melt"],"a"=>0],
    ["q"=>"If it rains, we ___ at home.","options"=>["stay","stayed","will stay"],"a"=>2],
    ["q"=>"If I ___ you, I would study more.","options"=>["am","were","was"],"a"=>1],
    ["q"=>"If she ___ harder, she’ll pass.","options"=>["studies","studied","will study"],"a"=>0],
    ["q"=>"If I had a car, I ___ drive to work.","options"=>["will","would","can"],"a"=>1],
    ["q"=>"Food ___ if you leave it out.","options"=>["goes bad","will go bad","went bad"],"a"=>0],
    ["q"=>"If we hurry, we ___ the bus.","options"=>["catch","will catch","caught"],"a"=>1],
    ["q"=>"If he were taller, he ___ basketball.","options"=>["would play","will play","plays"],"a"=>0],
    ["q"=>"If you don’t water plants, they ___ .","options"=>["will die","die","died"],"a"=>1],
    ["q"=>"If I see him, I ___ hello.","options"=>["say","will say","said"],"a"=>1],
    ["q"=>"If I had more time, I ___ a hobby.","options"=>["would start","will start","start"],"a"=>0],
    ["q"=>"If it snows, we ___ home.","options"=>["stay","will stay","stayed"],"a"=>1],
    ["q"=>"If you mix red and blue, you ___ purple.","options"=>["get","will get","got"],"a"=>0],
    ["q"=>"If she called, I ___ answer.","options"=>["would","will","am"],"a"=>0],
    ["q"=>"If he eats less sugar, he ___ healthier.","options"=>["will be","is","was"],"a"=>0]
  ],
  "flash"=>[
    ["term"=>"would","translation"=>"бы","context"=>"I would go"],
    ["term"=>"If I were you","translation"=>"на твоём месте","context"=>"advice structure"],
    ["term"=>"zero conditional","translation"=>"нулевой условный","context"=>"facts"]
  ]
],

[
  "id"=>"lesson11",
  "title"=>"Gerund vs Infinitive",
  "level"=>"Upper-Intermediate",
  "theory"=>"
    <p>После некоторых глаголов используется <b>герундий (V-ing)</b>, после других — <b>инфинитив (to + V)</b>. 
    Иногда смысл меняется: <em>remember doing</em> (вспомнить, что сделал), 
    <em>remember to do</em> (не забыть сделать).</p>
    <p><b>После V-ing:</b> enjoy, avoid, finish, suggest, mind, keep, admit. 
    <b>После to + V:</b> want, need, decide, plan, learn, agree, hope. 
    <b>Оба варианта с разным смыслом:</b> stop, remember, forget, try.</p>",
  "examples"=>[
    "I enjoy reading books.",
    "She decided to go home.",
    "We stopped talking.",
    "Don’t forget to call me.",
    "Try restarting your PC."
  ],
  "links"=>[
    ["title"=>"Gerund vs Infinitive", "url"=>"https://www.youtube.com/results?search_query=gerund+vs+infinitive+explained"]
  ],
  "quiz"=>[
    ["q"=>"I enjoy ___ (read).","options"=>["to read","reading","read"],"a"=>1],
    ["q"=>"She decided ___ (leave).","options"=>["leaving","to leave","leave"],"a"=>1],
    ["q"=>"He stopped ___ (smoke).","options"=>["smoke","to smoke","smoking"],"a"=>2],
    ["q"=>"Don’t forget ___ (call) me.","options"=>["calling","to call","call"],"a"=>1],
    ["q"=>"We finished ___ (work).","options"=>["to work","working","work"],"a"=>1],
    ["q"=>"I want ___ (go) there.","options"=>["going","to go","go"],"a"=>1],
    ["q"=>"He admitted ___ (cheat).","options"=>["cheating","to cheat","cheat"],"a"=>0],
    ["q"=>"Try ___ (restart) your PC.","options"=>["restarting","to restart","restart"],"a"=>0],
    ["q"=>"I promised ___ (help) her.","options"=>["helping","to help","help"],"a"=>1],
    ["q"=>"He avoided ___ (talk) about it.","options"=>["talking","to talk","talk"],"a"=>0],
    ["q"=>"I forgot ___ (turn off) the light.","options"=>["turning off","to turn off","turn off"],"a"=>1],
    ["q"=>"She enjoys ___ (cook).","options"=>["cooking","to cook","cook"],"a"=>0],
    ["q"=>"They plan ___ (move) abroad.","options"=>["moving","to move","move"],"a"=>1],
    ["q"=>"He learned ___ (drive).","options"=>["driving","to drive","drive"],"a"=>1],
    ["q"=>"Stop ___ (make) excuses!","options"=>["making","to make","make"],"a"=>0]
  ],
  "flash"=>[
    ["term"=>"gerund","translation"=>"герундий (V-ing)","context"=>"enjoy reading"],
    ["term"=>"infinitive","translation"=>"инфинитив (to + V)","context"=>"want to go"],
    ["term"=>"try / stop / remember","translation"=>"глаголы с разным смыслом","context"=>"try to do / try doing"]
  ]
],

[
  "id"=>"lesson12",
  "title"=>"Reported Speech",
  "level"=>"Upper-Intermediate",
  "theory"=>"
    <p>В косвенной речи время сдвигается назад: <em>He said he was tired</em>. 
    <b>say → said</b>, <b>tell → told (someone)</b>. 
    <b>Present → Past</b>, <b>Past → Past Perfect</b>, <b>will → would</b>.</p>
    <p>Слова времени тоже меняются: <em>today → that day, tomorrow → the next day, now → then</em>.</p>",
  "examples"=>[
    "He said he was busy.",
    "She told me she had finished.",
    "They said they would come."
  ],
  "links"=>[
    ["title"=>"Reported Speech", "url"=>"https://www.youtube.com/results?search_query=reported+speech+explained"]
  ],
  "quiz"=>[
    ["q"=>"He said he ___ (be) tired.","options"=>["is","was","were"],"a"=>1],
    ["q"=>"She said she ___ (finish) it.","options"=>["had finished","finished","has finished"],"a"=>0],
    ["q"=>"They said they ___ (come) soon.","options"=>["will come","would come","came"],"a"=>1],
    ["q"=>"He told me he ___ (see) her.","options"=>["had seen","saw","see"],"a"=>0],
    ["q"=>"She said she ___ (can) do it.","options"=>["could","can","will"],"a"=>0],
    ["q"=>"He said he ___ (go) to Paris.","options"=>["was going","had gone","went"],"a"=>1],
    ["q"=>"She said she ___ (like) chocolate.","options"=>["liked","likes","had liked"],"a"=>0],
    ["q"=>"He said he ___ (not be) late.","options"=>["wasn’t","hadn’t been","isn’t"],"a"=>1],
    ["q"=>"They said they ___ (meet) her.","options"=>["had met","met","meet"],"a"=>0],
    ["q"=>"He said he ___ (study) English.","options"=>["was studying","studied","had studied"],"a"=>0],
    ["q"=>"She said she ___ (be) at home.","options"=>["was","is","were"],"a"=>0],
    ["q"=>"He told me he ___ (want) to help.","options"=>["wanted","wants","had wanted"],"a"=>0],
    ["q"=>"She said she ___ (will) go there.","options"=>["would","will","shall"],"a"=>0],
    ["q"=>"They said they ___ (not see) the film.","options"=>["hadn’t seen","didn’t see","don’t see"],"a"=>0],
    ["q"=>"He said he ___ (be) late that day.","options"=>["was","is","will be"],"a"=>0]
  ],
  "flash"=>[
    ["term"=>"tense shift","translation"=>"сдвиг времени","context"=>"is → was"],
    ["term"=>"said / told","translation"=>"сказал / рассказал","context"=>"said (без объекта), told me (с объектом)"],
    ["term"=>"backshift","translation"=>"смещение времён","context"=>"will → would"]
  ]
],

[
  "id"=>"lesson13",
  "title"=>"Phrasal Verbs",
  "level"=>"Upper-Intermediate",
  "theory"=>"
    <p>Фразовые глаголы состоят из <b>глагола + частицы (up, off, out, in, on)</b>. 
    Значение часто идиоматическое: <em>give up</em> — сдаваться, 
    <em>look after</em> — заботиться, <em>turn on</em> — включать.</p>
    <p>Есть разделяемые (<em>turn off the light / turn the light off</em>) и неразделяемые (<em>look after</em>).</p>",
  "examples"=>[
    "Don’t give up!",
    "She looks after her little brother.",
    "Turn off the TV.",
    "Pick up the phone."
  ],
  "links"=>[
    ["title"=>"Phrasal Verbs", "url"=>"https://www.youtube.com/results?search_query=phrasal+verbs+english"]
  ],
  "quiz"=>[
    ["q"=>"Don’t ___ (сдаваться)!","options"=>["give up","look after","turn on"],"a"=>0],
    ["q"=>"She ___ (заботится) her brother.","options"=>["looks after","takes off","puts out"],"a"=>0],
    ["q"=>"Please ___ (включи) the light.","options"=>["turn on","pick up","give up"],"a"=>0],
    ["q"=>"He ___ (подобрал) the pen.","options"=>["picked up","looked after","turned off"],"a"=>0],
    ["q"=>"They ___ (отменили) the meeting.","options"=>["called off","gave up","picked up"],"a"=>0],
    ["q"=>"I need to ___ (заполнить) this form.","options"=>["fill in","fill out","fill up"],"a"=>1],
    ["q"=>"He ___ (разобрался) with the problem.","options"=>["sorted out","gave up","turned on"],"a"=>0],
    ["q"=>"Can you ___ (приглушить) the TV?","options"=>["turn down","turn up","turn off"],"a"=>0],
    ["q"=>"We ___ (встретились) by chance.","options"=>["ran into","gave up","took off"],"a"=>0],
    ["q"=>"He ___ (улетел) yesterday.","options"=>["took off","went off","got off"],"a"=>0],
    ["q"=>"Please ___ (подожди).","options"=>["hold on","pick up","give up"],"a"=>0],
    ["q"=>"She ___ (выросла) in Paris.","options"=>["grew up","stood up","showed up"],"a"=>0],
    ["q"=>"He ___ (появился) late.","options"=>["showed up","stood up","picked up"],"a"=>0],
    ["q"=>"They ___ (перенесли) the meeting.","options"=>["put off","take off","turn off"],"a"=>0],
    ["q"=>"He ___ (отдал) his books to the library.","options"=>["gave away","took away","brought up"],"a"=>0]
  ],
  "flash"=>[
    ["term"=>"give up","translation"=>"сдаваться","context"=>"never give up"],
    ["term"=>"look after","translation"=>"заботиться","context"=>"look after children"],
    ["term"=>"turn off","translation"=>"выключать","context"=>"turn off the light"]
  ]
],

[
  "id"=>"lesson14",
"title"=>"Comparatives & Superlatives",
"level"=>"Advanced",
  "theory"=>"
    <p>Сравнительная степень — <b>adj + -er / more + adj</b>: <em>taller, more interesting</em>. 
    Превосходная — <b>the + adj + -est / the most + adj</b>: <em>the biggest, the most beautiful</em>.</p>
    <p>Неправильные: <em>good → better → the best</em>, <em>bad → worse → the worst</em>, <em>far → farther/further → the farthest/furthest</em>.</p>",
  "examples"=>[
    "My house is bigger than yours.",
    "This is the most beautiful place.",
    "She is taller than her brother."
  ],
  "links"=>[
    ["title"=>"Comparatives & Superlatives", "url"=>"https://www.youtube.com/results?search_query=comparatives+and+superlatives"]
  ],
  "quiz"=>[
    ["q"=>"Tom is ___ (tall) than Jim.","options"=>["taller","more tall","the tallest"],"a"=>0],
    ["q"=>"This is ___ (beautiful) city.","options"=>["the most beautiful","more beautiful","beautiful"],"a"=>0],
    ["q"=>"This exam is ___ (easy) than that one.","options"=>["easier","more easy","the easiest"],"a"=>0],
    ["q"=>"He’s the ___ (good) student.","options"=>["best","better","good"],"a"=>0],
    ["q"=>"Today is ___ (bad) day.","options"=>["worse","the worst","bad"],"a"=>0],
    ["q"=>"She runs ___ (fast) than me.","options"=>["faster","more fast","fastest"],"a"=>0],
    ["q"=>"It’s ___ (interesting) book I’ve read.","options"=>["the most interesting","most interesting","more interesting"],"a"=>0],
    ["q"=>"This building is ___ (high) in the city.","options"=>["the highest","highest","higher"],"a"=>0],
    ["q"=>"He’s ___ (young) than her.","options"=>["younger","more young","the youngest"],"a"=>0],
    ["q"=>"It’s ___ (cold) today than yesterday.","options"=>["colder","more cold","the coldest"],"a"=>0],
    ["q"=>"He’s ___ (clever) boy in the class.","options"=>["the cleverest","cleverer","most clever"],"a"=>0],
    ["q"=>"My car is ___ (expensive) than yours.","options"=>["more expensive","the most expensive","expensiver"],"a"=>0],
    ["q"=>"She’s ___ (far) than me.","options"=>["further","more far","farther"],"a"=>0],
    ["q"=>"That’s ___ (bad) result.","options"=>["worse","the worse","badder"],"a"=>0],
    ["q"=>"This is ___ (good) cake ever!","options"=>["the best","best","better"],"a"=>0]
  ],
  "flash"=>[
    ["term"=>"comparative","translation"=>"сравнительная степень","context"=>"taller / more beautiful"],
    ["term"=>"superlative","translation"=>"превосходная степень","context"=>"the best / the most interesting"],
    ["term"=>"irregular","translation"=>"неправильные формы","context"=>"good – better – best"]
  ]
],

[
  "id"=>"lesson15",
"title"=>"Comparatives & Superlatives",
"level"=>"Advanced",
  "theory"=>"
    <p><b>Время:</b> <em>at</em> — точка (at 5 pm), <em>on</em> — день/дата (on Monday), <em>in</em> — месяц/год/период (in June, in 2025).</p>
    <p><b>Место:</b> <em>at</em> — точка (at the bus stop), <em>in</em> — внутри (in the room), <em>on</em> — поверхность (on the table).</p>",
  "examples"=>[
    "I was born in 2001.",
    "Let’s meet at 5 o’clock on Friday.",
    "The keys are on the table."
  ],
  "links"=>[
    ["title"=>"Prepositions of Time and Place", "url"=>"https://www.youtube.com/results?search_query=prepositions+of+time+and+place"]
  ],
  "quiz"=>[
    ["q"=>"I was born ___ 2001.","options"=>["in","on","at"],"a"=>0],
    ["q"=>"Let’s meet ___ 5 o’clock.","options"=>["at","on","in"],"a"=>0],
    ["q"=>"We go to the park ___ Sundays.","options"=>["on","in","at"],"a"=>0],
    ["q"=>"He lives ___ New York.","options"=>["in","on","at"],"a"=>0],
    ["q"=>"The picture is ___ the wall.","options"=>["on","at","in"],"a"=>0],
    ["q"=>"We’ll go there ___ June.","options"=>["in","on","at"],"a"=>0],
    ["q"=>"They met ___ the bus stop.","options"=>["at","on","in"],"a"=>0],
    ["q"=>"The car is ___ the garage.","options"=>["in","on","at"],"a"=>0],
    ["q"=>"He’s sitting ___ the chair.","options"=>["on","in","at"],"a"=>1],
    ["q"=>"It’s cold ___ the morning.","options"=>["in","on","at"],"a"=>0],
    ["q"=>"The shop closes ___ 9 pm.","options"=>["at","in","on"],"a"=>0],
    ["q"=>"She was born ___ May 14th.","options"=>["on","in","at"],"a"=>0],
    ["q"=>"He’s waiting ___ the door.","options"=>["at","on","in"],"a"=>0],
    ["q"=>"They work ___ an office.","options"=>["in","on","at"],"a"=>0],
    ["q"=>"The cat is ___ the table.","options"=>["on","in","at"],"a"=>0]
  ],
  "flash"=>[
    ["term"=>"at","translation"=>"в (точное время / место)","context"=>"at 5, at the station"],
    ["term"=>"on","translation"=>"в (дни / поверхность)","context"=>"on Monday, on the table"],
    ["term"=>"in","translation"=>"в (месяцы, годы, внутри)","context"=>"in June, in Paris"]
  ]
]

  ];


/* ==========================================================
   Часть 3 — мини-API: уроки и прогресс (без БД)
*/

if (!isset($_SESSION["scores"])) { $_SESSION["scores"] = []; }
function scores_read(){ return $_SESSION["scores"]; }
function scores_set($lessonId,$score){
  $s = $_SESSION["scores"];
  $s[$lessonId] = max(0,(int)$score);
  $_SESSION["scores"] = $s;
  return $s;
}

if (isset($_GET["api"])) {
  header("Content-Type: application/json; charset=utf-8");
  $act = $_GET["api"];
  if ($act === "lessons") {
    echo json_encode($LESSONS, JSON_UNESCAPED_UNICODE); exit;
  }
  if ($act === "progress.read") {
    echo json_encode(["scores"=>scores_read()], JSON_UNESCAPED_UNICODE); exit;
  }
  if ($act === "progress.set") {
    $lessonId = $_POST["lessonId"] ?? null;
    $score = (int)($_POST["score"] ?? 0);
    if(!$lessonId){ http_response_code(400); echo json_encode(["error"=>"lessonId required"]); exit; }
    echo json_encode(["ok"=>true,"scores"=>scores_set($lessonId,$score)], JSON_UNESCAPED_UNICODE); exit;
  }
  http_response_code(404); echo json_encode(["error"=>"unknown api"]); exit;
}


?>
﻿<!doctype html>
<html lang="en" data-theme="light">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>EduVerse — English that sticks</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --brand:#7b6ef6;
      --brand-2:#2bd2c8;
      --bg:linear-gradient(180deg,#f9fbff 0%,#eef1ff 100%);
      --panel:#ffffff;
      --card:#ffffff;
      --text:#0f172a;
      --muted:#475569;
      --border:rgba(15,23,42,.08);
      --shadow:0 15px 45px rgba(76,95,179,.12);
      --radius:18px;
      --glass:rgba(255,255,255,.7);
    }
    [data-theme="dark"]{
      --bg:radial-gradient(1200px 800px at 10% -10%,rgba(123,110,246,.18),transparent 60%), #0c1221;
      --panel:rgba(17,23,40,.72);
      --card:#10192d;
      --text:#e4e9f5;
      --muted:#b7c1d9;
      --border:rgba(226,232,240,.08);
      --shadow:0 18px 50px rgba(0,0,0,.45);
      --glass:rgba(16,25,45,.7);
    }
    *{box-sizing:border-box;}
    body{
      margin:0;
      font-family:"Manrope",system-ui,-apple-system,"Segoe UI",sans-serif;
      font-size:16.5px;
      background:var(--bg);
      color:var(--text);
      line-height:1.6;
      min-height:100vh;
      position:relative;
      overflow-x:hidden;
    }
    a{text-decoration:none;color:inherit;}
    header{
      position:sticky;top:0;z-index:30;
      backdrop-filter:blur(16px);
      background:var(--glass);
      border-bottom:1px solid var(--border);
      padding:12px 18px;
      box-shadow:0 10px 25px rgba(0,0,0,.06);
    }
    .shell{max-width:1180px;margin:0 auto;padding:0 6px;}
    .nav{
      display:flex;align-items:center;justify-content:space-between;gap:12px;
    }
    .brand{
      display:flex;align-items:center;gap:12px;font-weight:700;font-size:20px;
      letter-spacing:-.02em;
    }
    .brand-mark{
      width:40px;height:40px;border-radius:14px;
      background:linear-gradient(135deg,var(--brand),var(--brand-2));
      display:grid;place-items:center;
      color:#fff;font-weight:700;box-shadow:var(--shadow);
    }
    nav a{
      padding:9px 12px;border-radius:12px;font-weight:600;
      transition:.18s ease;
      color:var(--muted);
    }
    nav a.active{background:linear-gradient(135deg,var(--brand),var(--brand-2));color:#fff;}
    nav a:hover{color:var(--text);}
    .nav-actions{display:flex;align-items:center;gap:10px;}
    .pill-group{display:flex;gap:8px;align-items:center;}
    .pill{
      padding:8px 12px;
      border-radius:999px;
      border:1px solid var(--border);
      background:var(--card);
      color:var(--text);
      font-weight:600;
      cursor:pointer;
      transition:.18s ease;
    }
    .pill.active{background:linear-gradient(135deg,var(--brand),var(--brand-2));color:#fff;border-color:transparent;box-shadow:var(--shadow);}
    .btn{
      display:inline-flex;align-items:center;justify-content:center;gap:8px;
      padding:12px 16px;border-radius:14px;
      border:1px solid var(--border);
      background:var(--card);
      color:var(--text);
      font-weight:700;
      letter-spacing:-.01em;
      cursor:pointer;
      transition:.2s ease;
      box-shadow:0 10px 30px rgba(0,0,0,.06);
    }
    .btn.primary{background:linear-gradient(135deg,var(--brand),var(--brand-2));color:#fff;border:none;box-shadow:var(--shadow);}
    .btn.ghost{background:transparent;border:1px solid var(--border);color:var(--text);}
    .btn:hover{transform:translateY(-1px);box-shadow:0 14px 36px rgba(0,0,0,.12);}
    main{padding:32px 18px 72px;}
    section{margin:0 auto;max-width:1180px;}
    .hero{
      background:radial-gradient(1400px 900px at -10% -10%,rgba(123,110,246,.16),transparent 55%), linear-gradient(135deg,rgba(123,110,246,.16),rgba(43,210,200,.08)), var(--card);
      border:1px solid var(--border);
      border-radius:28px;
      padding:38px 32px;
      box-shadow:var(--shadow);
      position:relative;
      overflow:hidden;
    }
    .hero::after{
      content:"";
      position:absolute;
      width:360px;height:360px;
      background:radial-gradient(circle,rgba(123,110,246,.28),transparent 60%);
      right:-120px;top:-160px;pointer-events:none;
      filter:blur(10px);
    }
    .hero-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:28px;align-items:center;}
    .eyebrow{display:inline-flex;gap:8px;align-items:center;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:12px;color:var(--muted);}
    .eyebrow .dot{width:8px;height:8px;border-radius:50%;background:linear-gradient(135deg,var(--brand),var(--brand-2));box-shadow:0 0 0 6px rgba(123,110,246,.12);}
    h1{font-family:"Space Grotesk", "Manrope", system-ui;letter-spacing:-.03em;line-height:1.08;font-size:40px;margin:10px 0 12px;}
    p{color:var(--muted);font-size:16.5px;}
    .stats{display:flex;gap:12px;flex-wrap:wrap;margin-top:16px;}
    .stat{padding:12px 14px;border-radius:14px;border:1px solid var(--border);background:rgba(255,255,255,.4);color:var(--text);min-width:120px;}
    .stat strong{font-size:20px;display:block;}
    .card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius:20px;
      padding:22px;
      box-shadow:var(--shadow);
      position:relative;
      overflow:hidden;
      min-height:220px;
    }
    .card.soft{background:linear-gradient(145deg,rgba(123,110,246,.1),rgba(43,210,200,.08));}
    .section-head{display:flex;align-items:flex-end;justify-content:space-between;gap:12px;margin:32px 0 18px;}
    h2{font-family:"Space Grotesk","Manrope";letter-spacing:-.02em;margin:0;font-size:30px;}
    .muted{color:var(--muted);font-size:16px;}
    .grid{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
      gap:16px;
    }
    .grid.lessons{
      grid-template-columns:repeat(auto-fit,minmax(340px,1fr));
    }
    .theory{
      max-height:170px;
      overflow:auto;
      padding-right:6px;
      scrollbar-width:thin;
      font-size:17px;
      scrollbar-color: var(--brand) transparent;
    }
    .theory::-webkit-scrollbar{width:6px;}
    .theory::-webkit-scrollbar-thumb{background:linear-gradient(var(--brand),var(--brand-2));border-radius:12px;}
    .theory::-webkit-scrollbar-track{background:transparent;}
    .theory::-webkit-scrollbar-button{display:none;height:0;width:0;}
    .lesson-meta{display:flex;gap:8px;flex-wrap:wrap;margin:10px 0;}
    .chip{
      padding:6px 10px;border-radius:10px;font-size:12px;font-weight:700;
      background:rgba(123,110,246,.12);color:var(--text);
    }
    .card .title{font-weight:800;font-size:20px;margin:4px 0;}
    .actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px;}
    .table{width:100%;border-collapse:collapse;}
    .table th,.table td{padding:12px;text-align:left;border-bottom:1px solid var(--border);}
    .table thead th{background:rgba(123,110,246,.08);color:var(--text);}
    footer{border-top:1px solid var(--border);padding:24px 18px;color:var(--muted);text-align:center;}
    .bg-dots::after{
      content:"";
      position:absolute;inset:0;
      background-image:radial-gradient(rgba(0,0,0,.05) 1px, transparent 0);
      background-size:18px 18px;
      opacity:.35;
      pointer-events:none;
    }
    .cta-row{display:flex;gap:12px;flex-wrap:wrap;margin-top:18px;}
    .inline-metrics{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-top:16px;}
    .subtle{font-size:14px;color:var(--muted);}
    .quiz-options{display:grid;gap:10px;}
    .flashcard{
      background:var(--card);
      border:1px solid var(--border);
      border-radius:22px;
      padding:32px;
      text-align:center;
      box-shadow:var(--shadow);
      min-height:240px;
    }
    .progress-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px;}
    .badge{display:inline-flex;align-items:center;gap:6px;font-weight:700;color:var(--text);}
    .badge .dot{width:8px;height:8px;border-radius:50%;background:linear-gradient(135deg,var(--brand),var(--brand-2));}
    @media (max-width:860px){
      .hero-grid{grid-template-columns:1fr;}
      nav{display:none;}
    }
    .theme-btn svg{width:20px;height:20px;}
  </style>
</head>
<body>
  <div class="bg-shapes">
    <span class="blob" style="position:absolute;top:-120px;left:-120px;width:260px;height:260px;background:radial-gradient(circle,rgba(123,110,246,.25),transparent 65%);filter:blur(16px);"></span>
    <span class="blob" style="position:absolute;bottom:-120px;right:-120px;width:260px;height:260px;background:radial-gradient(circle,rgba(43,210,200,.22),transparent 65%);filter:blur(16px);"></span>
  </div>
  <header>
    <div class="shell nav">
      <div class="brand">
        <span class="brand-mark">EV</span>
        <div>EduVerse</div>
      </div>
      <nav id="mainNav">
        <a href="#home" data-route="home" data-i18n="navHome" class="active">Home</a>
        <a href="#lessons" data-route="lessons" data-i18n="navLessons">Lessons</a>
        <a href="#quiz" data-route="quiz" data-i18n="navQuiz">Quiz</a>
        <a href="#flash" data-route="flash" data-i18n="navFlash">Flashcards</a>
        <a href="#progress" data-route="progress" data-i18n="navProgress">Progress</a>
      </nav>
      <div class="nav-actions">
        <div class="pill-group" id="langSwitcher">
          <button class="pill active" data-lang="en">EN</button>
          <button class="pill" data-lang="ru">RU</button>
          <button class="pill" data-lang="tg">TJ</button>
        </div>
        <button class="btn ghost theme-btn" id="themeToggle" type="button" aria-label="Toggle theme">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.5-6.5-1.5 1.5M8 16l-1.5 1.5m12 0L17 16m-7-7-1.5-1.5"/>
          </svg>
        </button>
      </div>
    </div>
  </header>

  <main id="app"></main>

  <footer>
    <div class="shell">© 2025 EduVerse — keep moving, one small lesson at a time.</div>
  </footer>

  <script>
    const THEME_KEY = "ev_theme";
    const LANG_KEY = "ev_lang";
    const app = document.getElementById("app");

    const I18N = {
      en:{
        navHome:"Home", navLessons:"Lessons", navQuiz:"Quiz", navFlash:"Flashcards", navProgress:"Progress",
        heroTitle:"Learn English faster with guided micro-lessons",
        heroSubtitle:"Structured lessons, quizzes, and flashcards tuned to your level.",
        heroCTA1:"Start learning", heroCTA2:"Take a quiz",
        stat1:"15 guided lessons", stat2:"Quizzes + flashcards", stat3:"Progress saved locally",
        featuresTitle:"Designed to keep you going",
        featuresSubtitle:"Every section is crafted so you know what to do next.",
        feature1Title:"Cohesive lessons", feature1Text:"Clear theory with examples you can skim quickly.",
        feature2Title:"Practice built-in", feature2Text:"Jump straight into quizzes and flashcards per topic.",
        feature3Title:"Night & light", feature3Text:"Smooth theme toggle that remembers your choice.",
        lessonTitle:"Lessons", lessonSubtitle:"Browse the path from beginner to advanced.",
        lessonQuiz:"Take quiz", lessonFlash:"Open flashcards",
        practiceTitle:"Practice your way",
        practiceQuiz:"Instant quizzes", practiceQuizText:"Quick checks after each lesson to confirm what stuck.",
        practiceFlash:"Smart flashcards", practiceFlashText:"Reveal translations and context to stay sharp.",
        practiceProgress:"Progress tracker", practiceProgressText:"See where you stand with simple score snapshots.",
        quizTitle:"Choose a quiz", quizSubtitle:"Test yourself and track your score.", startQuiz:"Start quiz",
        questionLabel:"Question", of:"of", scoreLabel:"Score",
        doneTitle:"Finished!", doneLesson:"You completed", anotherQuiz:"Back to quizzes", goProgress:"View progress",
        flashTitle:"Flashcards", flashSubtitle:"Flip cards to recall translations.", flipCard:"Flip card",
        prev:"Prev", next:"Next", back:"Back",
        progressTitle:"Progress", progressSubtitle:"Your best scores are saved in this browser.",
        colLesson:"Lesson", colLevel:"Level", colScore:"Score", noData:"No progress yet",
        resetLocal:"Reset local progress", keepPracticing:"Keep practicing",
        eyebrow:"Language that feels alive"
      },
      ru:{
        navHome:"Главная", navLessons:"Уроки", navQuiz:"Квизы", navFlash:"Карточки", navProgress:"Прогресс",
        heroTitle:"Учите английский быстрее с направляющими микро-уроками",
        heroSubtitle:"Структурные уроки, квизы и карточки под ваш уровень.",
        heroCTA1:"Начать обучение", heroCTA2:"Пройти квиз",
        stat1:"15 готовых уроков", stat2:"Квизы + карточки", stat3:"Прогресс сохраняется локально",
        featuresTitle:"Сделано, чтобы не останавливаться",
        featuresSubtitle:"Каждый блок подсказывает следующий шаг.",
        feature1Title:"Связные уроки", feature1Text:"Чёткая теория и примеры, которые легко пролистать.",
        feature2Title:"Практика внутри", feature2Text:"Сразу переходите к квизам и карточкам по теме.",
        feature3Title:"Ночной и дневной режимы", feature3Text:"Плавное переключение темы и сохранение выбора.",
        lessonTitle:"Уроки", lessonSubtitle:"Маршрут от новичка до продвинутого.",
        lessonQuiz:"Пройти квиз", lessonFlash:"Открыть карточки",
        practiceTitle:"Практикуйтесь так, как удобно",
        practiceQuiz:"Мгновенные квизы", practiceQuizText:"Быстрые проверки после урока, чтобы понять, что запомнилось.",
        practiceFlash:"Умные карточки", practiceFlashText:"Перевод и контекст по клику — запоминайте осознанно.",
        practiceProgress:"Трекер прогресса", practiceProgressText:"Видно, где вы находитесь, в одной таблице.",
        quizTitle:"Выберите квиз", quizSubtitle:"Проверьте себя и смотрите баллы.", startQuiz:"Начать квиз",
        questionLabel:"Вопрос", of:"из", scoreLabel:"Счёт",
        doneTitle:"Готово!", doneLesson:"Вы завершили", anotherQuiz:"Назад к квизам", goProgress:"Посмотреть прогресс",
        flashTitle:"Карточки", flashSubtitle:"Переворачивайте карты и вспоминайте перевод.", flipCard:"Перевернуть",
        prev:"Назад", next:"Далее", back:"Назад",
        progressTitle:"Прогресс", progressSubtitle:"Лучшие результаты хранятся в этом браузере.",
        colLesson:"Урок", colLevel:"Уровень", colScore:"Баллы", noData:"Пока нет данных",
        resetLocal:"Сбросить локальный прогресс", keepPracticing:"Продолжить практику",
        eyebrow:"Живой язык каждый день"
      },
      tg:{
        navHome:"Асосӣ", navLessons:"Дарсҳо", navQuiz:"Квиз", navFlash:"Флешкортҳо", navProgress:"Пешрафт",
        heroTitle:"Англисӣро зудтар бо дарсҳои кӯтоҳ омӯзед",
        heroSubtitle:"Дарсҳои сохторӣ, квиз ва флешкортҳо барои сатҳи шумо.",
        heroCTA1:"Оғози омӯзиш", heroCTA2:"Санҷиши квиз",
        stat1:"15 дарси тайёр", stat2:"Квиз + флешкорт", stat3:"Пешрафт дар браузер ҳифз мешавад",
        featuresTitle:"Дизайн барои идома додан",
        featuresSubtitle:"Ҳар бахш қадами навбатиро нишон медиҳад.",
        feature1Title:"Дарсҳои пайваста", feature1Text:"Назария ва мисолҳои равшан барои хондани зуд.",
        feature2Title:"Машқ дарунсохт", feature2Text:"Бевосита ба квиз ва флешкортҳо гузаред.",
        feature3Title:"Режими шабона ва рӯшан", feature3Text:"Гузариши ҳамвор ва нигоҳдории интихоб.",
        lessonTitle:"Дарсҳо", lessonSubtitle:"Роҳ аз шурӯъкунанда то пешрафта.",
        lessonQuiz:"Квизро гузаронед", lessonFlash:"Флешкортҳоро кушоед",
        practiceTitle:"Тамрин ба услуби худ",
        practiceQuiz:"Квизҳои фаврӣ", practiceQuizText:"Санҷиши зуд пас аз ҳар дарс барои фаҳмидани чизҳои дар ёдмонда.",
        practiceFlash:"Флешкортҳои зирак", practiceFlashText:"Тарҷума ва контекстро бинед ва дар хотир доред.",
        practiceProgress:"Назорати пешрафт", practiceProgressText:"Дар як ҷадвал бубинед, ки дар куҷо қарор доред.",
        quizTitle:"Квизро интихоб кунед", quizSubtitle:"Худро бисанҷед ва холҳоро бинед.", startQuiz:"Оғози квиз",
        questionLabel:"Савол", of:"аз", scoreLabel:"Ҳисоб",
        doneTitle:"Анҷом ёфт!", doneLesson:"Шумо тамом кардед", anotherQuiz:"Ба квизҳо баргардед", goProgress:"Пешрафтро бинед",
        flashTitle:"Флешкортҳо", flashSubtitle:"Кортҳоро гардонед ва тарҷумаро ёд кунед.", flipCard:"Гардондан",
        prev:"Қафо", next:"Баъдӣ", back:"Бозгашт",
        progressTitle:"Пешрафт", progressSubtitle:"Беҳтарин натиҷаҳо дар ин браузер нигоҳ дошта мешаванд.",
        colLesson:"Дарс", colLevel:"Сатҳ", colScore:"Ҳол", noData:"Ҳоло маълумот нест",
        resetLocal:"Пешрафти маҳаллиро пок кунед", keepPracticing:"Идома диҳед",
        eyebrow:"Забони зинда, ҳар рӯз"
      }
    };

    const state = {
      theme: loadTheme(),
      lang: loadLang(),
      lessons: []
    };
    function loadTheme(){
      const saved = localStorage.getItem(THEME_KEY);
      if(saved === "dark" || saved === "light") return saved;
      return window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
    }
    function applyTheme(theme){
      document.documentElement.setAttribute("data-theme", theme);
      try{ localStorage.setItem(THEME_KEY, theme);}catch(e){}
    }
    function loadLang(){
      const saved = localStorage.getItem(LANG_KEY);
      return saved && I18N[saved] ? saved : "en";
    }
    function setLang(lang){
      state.lang = lang;
      try{ localStorage.setItem(LANG_KEY, lang);}catch(e){}
      syncLangUI();
      render();
    }
    function t(key){ return (I18N[state.lang] && I18N[state.lang][key]) || I18N.en[key] || key; }

    document.getElementById("themeToggle").addEventListener("click",()=>{
      state.theme = state.theme==="dark" ? "light" : "dark";
      applyTheme(state.theme);
    });

    document.getElementById("langSwitcher").addEventListener("click",(e)=>{
      const btn = e.target.closest("[data-lang]"); if(!btn) return;
      setLang(btn.dataset.lang);
    });

    window.addEventListener("hashchange", render);

    init();
    async function init(){
      applyTheme(state.theme);
      syncLangUI();
      try{
        const lessons = await api("lessons");
        state.lessons = normalizeLessons(lessons);
      }catch(err){
        console.error(err);
      }
      render();
    }

    function normalizeLessons(raw){
      const fallbackTitles = ["Present Simple","Present Continuous","Past Simple"];
      return (raw||[]).map((l,idx)=>{
        return {
          ...l,
          id: l.id || `lesson-${idx+1}`,
          title: l.title || fallbackTitles[idx] || `Lesson ${idx+1}`,
          level: l.level || "General",
          quiz: Array.isArray(l.quiz) ? l.quiz : [],
          flash: Array.isArray(l.flash) ? l.flash : []
        };
      });
    }

    function syncLangUI(){
      document.querySelectorAll("[data-i18n]").forEach(el=>{
        const key = el.dataset.i18n;
        if(key) el.textContent = t(key);
      });
      document.querySelectorAll("#langSwitcher .pill").forEach(btn=>{
        btn.classList.toggle("active", btn.dataset.lang === state.lang);
      });
    }

    function setActive(route){
      document.querySelectorAll("#mainNav a").forEach(a=>{
        a.classList.toggle("active", a.dataset.route === route);
      });
    }

    async function api(action, payload){
      const opts = payload ? { method:"POST", body: toForm(payload) } : {};
      const res = await fetch(`?api=${encodeURIComponent(action)}`, opts);
      if(!res.ok) throw new Error("API error");
      return await res.json();
    }
    function toForm(obj){ const f=new FormData(); Object.entries(obj||{}).forEach(([k,v])=>f.append(k,v)); return f; }

    function render(){
      const route = (location.hash||"#home").replace("#","");
      setActive(route);
      if(route==="lessons") return viewLessons();
      if(route==="quiz") return viewQuiz();
      if(route==="flash") return viewFlash();
      if(route==="progress") return viewProgress();
      return viewHome();
    }

    function viewHome(){
      const featured = (state.lessons||[]).slice(0,3);
      app.innerHTML = `
        <section class="hero">
          <div class="hero-grid">
            <div>
              <div class="eyebrow"><span class="dot"></span>${t("eyebrow")}</div>
              <h1>${t("heroTitle")}</h1>
              <p>${t("heroSubtitle")}</p>
              <div class="cta-row">
                <a class="btn primary" href="#lessons">${t("heroCTA1")}</a>
                <a class="btn ghost" href="#quiz">${t("heroCTA2")}</a>
              </div>
              <div class="stats">
                <div class="stat"><strong>01</strong><span class="subtle">${t("stat1")}</span></div>
                <div class="stat"><strong>02</strong><span class="subtle">${t("stat2")}</span></div>
                <div class="stat"><strong>03</strong><span class="subtle">${t("stat3")}</span></div>
              </div>
            </div>
            <div class="card bg-dots">
              <div class="badge"><span class="dot"></span>${t("featuresTitle")}</div>
              <p class="muted" style="margin:6px 0 14px">${t("featuresSubtitle")}</p>
              <div class="inline-metrics">
                <div class="card soft" style="min-height:120px">
                  <div class="title">${t("feature1Title")}</div>
                  <p class="muted">${t("feature1Text")}</p>
                </div>
                <div class="card" style="min-height:120px">
                  <div class="title">${t("feature2Title")}</div>
                  <p class="muted">${t("feature2Text")}</p>
                </div>
                <div class="card" style="min-height:120px">
                  <div class="title">${t("feature3Title")}</div>
                  <p class="muted">${t("feature3Text")}</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section>
          <div class="section-head">
            <div>
              <p class="muted">${t("lessonSubtitle")}</p>
              <h2>${t("lessonTitle")}</h2>
            </div>
            <a class="btn ghost" href="#lessons">${t("lessonTitle")}</a>
          </div>
          <div class="grid lessons">
            ${featured.map(l=>`
              <article class="card">
                <div class="lesson-meta">
                  <span class="chip">${l.level||""}</span>
                  <span class="muted">${l.id||""}</span>
                </div>
                <div class="title">${l.title||""}</div>
                <div class="muted theory">${l.theory||""}</div>
                <div class="actions">
                  <button class="btn primary" onclick='startQuiz("${l.id}")'>${t("lessonQuiz")}</button>
                  <button class="btn" onclick='openFlash("${l.id}")'>${t("lessonFlash")}</button>
                </div>
              </article>
            `).join("")}
          </div>
        </section>

        <section>
          <div class="section-head">
            <div>
              <p class="muted">${t("featuresSubtitle")}</p>
              <h2>${t("practiceTitle")}</h2>
            </div>
          </div>
          <div class="grid">
            <article class="card soft">
              <div class="title">${t("practiceQuiz")}</div>
              <p class="muted">${t("practiceQuizText")}</p>
              <div class="actions"><a class="btn primary" href="#quiz">${t("startQuiz")}</a></div>
            </article>
            <article class="card">
              <div class="title">${t("practiceFlash")}</div>
              <p class="muted">${t("practiceFlashText")}</p>
              <div class="actions"><a class="btn" href="#flash">${t("lessonFlash")}</a></div>
            </article>
            <article class="card">
              <div class="title">${t("practiceProgress")}</div>
              <p class="muted">${t("practiceProgressText")}</p>
              <div class="actions"><a class="btn ghost" href="#progress">${t("navProgress")}</a></div>
            </article>
          </div>
        </section>
      `;
      syncLangUI();
    }

    function viewLessons(){
      const lessons = state.lessons || [];
      app.innerHTML = `
        <section>
          <div class="section-head">
            <div>
              <p class="muted">${t("lessonSubtitle")}</p>
              <h2>${t("lessonTitle")}</h2>
            </div>
            <div class="badge"><span class="dot"></span>${lessons.length} ${t("lessonTitle").toLowerCase()}</div>
          </div>
          <div class="grid lessons">
            ${lessons.map(l=>`
              <article class="card">
                <div class="lesson-meta">
                  <span class="chip">${l.level||""}</span>
                  <span class="muted">${l.id||""}</span>
                </div>
                <div class="title">${l.title||""}</div>
                <div class="muted theory">${l.theory||""}</div>
                <div class="actions">
                  <button class="btn primary" onclick='startQuiz("${l.id}")'>${t("lessonQuiz")}</button>
                  <button class="btn" onclick='openFlash("${l.id}")'>${t("lessonFlash")}</button>
                </div>
              </article>
            `).join("")}
          </div>
        </section>
      `;
      syncLangUI();
    }

    function viewQuiz(){
      const lessons = state.lessons || [];
      app.innerHTML = `
        <section>
          <div class="section-head">
            <div>
              <p class="muted">${t("quizSubtitle")}</p>
              <h2>${t("quizTitle")}</h2>
            </div>
          </div>
          <div class="grid lessons">
            ${lessons.map(l=>`
              <article class="card">
                <div class="lesson-meta">
                  <span class="chip">${l.level||""}</span>
                </div>
                <div class="title">${l.title||""}</div>
                <p class="muted">${(l.quiz||[]).length} ${t("navQuiz").toLowerCase()}</p>
                <div class="actions">
                  <button class="btn primary" onclick='startQuiz("${l.id}")'>${t("startQuiz")}</button>
                </div>
              </article>
            `).join("")}
          </div>
        </section>
      `;
      syncLangUI();
    }

    function startQuiz(lessonId){
      const l = (state.lessons||[]).find(x=>x.id===lessonId);
      if(!l || !(l.quiz||[]).length){
        app.innerHTML = `<section><div class="card"><p class="muted">${t("navQuiz")} — ${t("noData")}</p></div></section>`;
        return;
      }
      let step=0, correct=0;

      const renderStep = ()=>{
        const item = l.quiz[step];
        app.innerHTML = `
          <section>
            <article class="card" style="padding:26px">
              <div class="muted">${l.title} · ${l.level||""}</div>
              <h2 style="margin:10px 0">${t("questionLabel")} ${step+1} ${t("of")} ${l.quiz.length}</h2>
              <p style="font-weight:700">${item.q}</p>
              <div class="quiz-options">
                ${item.options.map((opt,idx)=>`<button class="btn ghost" onclick="answer(${idx})">${opt}</button>`).join("")}
              </div>
              <p class="muted" style="margin-top:14px">${t("scoreLabel")}: ${correct}</p>
            </article>
          </section>
        `;
      };

      window.answer = async (idx)=>{
        if(idx === l.quiz[step].a) { correct++; }
        step++;
        if(step<l.quiz.length){ renderStep(); }
        else {
          await api("progress.set",{lessonId:l.id, score:correct});
          const loc = JSON.parse(localStorage.getItem("eduverse_scores")||"{}"); loc[l.id]=correct;
          localStorage.setItem("eduverse_scores", JSON.stringify(loc));
          app.innerHTML = `
            <section>
              <article class="card" style="padding:28px;text-align:center">
                <h2>${t("doneTitle")}</h2>
                <p class="muted">${t("doneLesson")}: <b>${l.title}</b></p>
                <p style="font-size:18px;font-weight:700">${correct} / ${l.quiz.length}</p>
                <div class="actions" style="justify-content:center;">
                  <a class="btn primary" href="#quiz">${t("anotherQuiz")}</a>
                  <a class="btn ghost" href="#progress">${t("goProgress")}</a>
                </div>
              </article>
            </section>
          `;
          syncLangUI();
        }
      };

      renderStep();
      syncLangUI();
    }

    function viewFlash(){
      const lessons = state.lessons || [];
      app.innerHTML = `
        <section>
          <div class="section-head">
            <div>
              <p class="muted">${t("flashSubtitle")}</p>
              <h2>${t("flashTitle")}</h2>
            </div>
          </div>
          <div class="grid">
            ${lessons.map(l=>`
              <article class="card">
                <div class="lesson-meta">
                  <span class="chip">${l.level||""}</span>
                </div>
                <div class="title">${l.title||""}</div>
                <div class="actions"><button class="btn primary" onclick='openFlash("${l.id}")'>${t("lessonFlash")}</button></div>
              </article>
            `).join("")}
          </div>
        </section>
      `;
      syncLangUI();
    }

    function openFlash(lessonId){
      const l = (state.lessons||[]).find(x=>x.id===lessonId);
      if(!l || !(l.flash||[]).length){
        app.innerHTML = `<section><div class="card"><p class="muted">${t("navFlash")} — ${t("noData")}</p><div class="actions"><a class="btn ghost" href="#flash">${t("back")}</a></div></div></section>`;
        return;
      }
      let i=0, show=false;

      const draw = ()=>{
        const c = (l.flash||[])[i];
        app.innerHTML = `
          <section>
            <article class="flashcard">
              <div class="muted">${l.title} · ${l.level||""}</div>
              <h2 style="font-size:30px;margin:10px 0">${c.term}</h2>
              <p class="muted" style="min-height:26px">
                ${show ? (c.translation + (c.context? " · <i>"+c.context+"</i>" : "")) : "···"}
              </p>
              <div class="actions" style="justify-content:center;">
                <button class="btn primary" onclick="toggleCard()">${t("flipCard")}</button>
                <button class="btn ghost" onclick="prevCard()">${t("prev")}</button>
                <button class="btn ghost" onclick="nextCard()">${t("next")}</button>
                <a class="btn" href="#flash">${t("back")}</a>
              </div>
            </article>
          </section>
        `;
        syncLangUI();
      };
      window.toggleCard = ()=>{ show=!show; draw(); };
      window.prevCard = ()=>{ i=(i-1+(l.flash||[]).length)%((l.flash||[]).length); show=false; draw(); };
      window.nextCard = ()=>{ i=(i+1)%((l.flash||[]).length); show=false; draw(); };
      draw();
    }

    async function viewProgress(){
      const server = await api("progress.read");
      const local = JSON.parse(localStorage.getItem("eduverse_scores")||"{}");
      const merged = {...local, ...server.scores};
      const lessons = state.lessons || [];
      const rows = lessons.map(l=>{
        const s = merged[l.id] ?? 0;
        const max = (l.quiz||[]).length || 0;
        return `<tr><td>${l.title}</td><td>${l.level||""}</td><td>${s} / ${max}</td></tr>`;
      }).join("");
      app.innerHTML = `
        <section>
          <div class="section-head">
            <div>
              <p class="muted">${t("progressSubtitle")}</p>
              <h2>${t("progressTitle")}</h2>
            </div>
          </div>
          <article class="card" style="padding:0">
            <div style="overflow:auto">
              <table class="table">
                <thead><tr><th>${t("colLesson")}</th><th>${t("colLevel")}</th><th>${t("colScore")}</th></tr></thead>
                <tbody>${rows || `<tr><td colspan="3" class="muted" style="padding:12px">${t("noData")}</td></tr>`}</tbody>
              </table>
            </div>
            <div class="progress-actions">
              <a class="btn primary" href="#quiz">${t("keepPracticing")}</a>
              <button class="btn ghost" onclick="clearLocal()">${t("resetLocal")}</button>
            </div>
          </article>
        </section>
      `;
      window.clearLocal = ()=>{ localStorage.removeItem("eduverse_scores"); viewProgress(); };
      syncLangUI();
    }
  </script>
</body>
</html>
