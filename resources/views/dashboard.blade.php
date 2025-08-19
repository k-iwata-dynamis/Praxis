<x-app-layout>


   <!-- コンテンツ表示領域 -->
    <div>
        <!-- コンテンツ背景-オレンジ -->
         <div class = "flex bg-orange-300 m-4 rounded">


            <!-- カピバラ表示部分 -->
             <div class="bg-white w-1/2 rounded-lg m-4 flex flex-col justify-center items-center align-middle">
                <div class="flex flex-col items-center justify-center p-4">

                    <div class="flex items-center">
                        <img src="{{ asset('images/capybara_with_a_pen.png') }}" alt="カピバラ" class="w-20 h-20">

                        <div class="text-center ml-4 whitespace-nowrap">
                        <h2 class="text-2xl font-bold">私と一緒にweb開発のための必須スキルを学びませんか?</h2>
                        <p>実務で使用するスキルのみ集めました</p>
                        </div>
                    </div>
                </div>

                <button class="rounded text-white text-center bg-orange-500 text-3xl w-auto h-auto">今すぐ登録</button>

             </div>

             <!-- 技術スタック表示部分 -->
              <div class="w-1/2 bg-orange-300 rounded-lg p-4 flex items-center justify-center">
                <ul class="flex flex-wrap justify-center gap-4">
                    <li><img src="{{ asset('images/Js_logo-removebg-preview.png') }}" alt="JS画像" class="w-20 h-20 object-contain rounded-lg"></li>
                    <li><img src="images/HTML_logo.webp" alt="HTML画像" class="w-20 h-20 object-contain"></li>
                    <li><img src="images/laravellogo.webp" alt="Laravelの画像" class="w-20 h-20 object-contain"></li>
                    <li><img src="images/php_PNG25.png" alt="PHPの画像" class="w-20 h-20 object-contain"></li>
                    <li><img src="images/Tailwind CSS.png" alt="Tailwind CSSの画像" class="h-20 w-20 object-contain"></li>
                </ul>
                

              </div>

         </div>
        <!-- コンテンツ背景-オレンジここまで -->

        <!-- サブコンテンツ　-->
         <h2>カピバラ先生と一緒にアプリ開発のスキルを習得しましょう</h2>

    </div>

</x-app-layout>
