<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coachtech お問い合せフォーム</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>
    <header class="header">
        <div class="header__inner">
            <a class="header__logo" href="/">
                coachtech お問い合せフォーム
            </a>
    </div>
    </header>
    
    <main>
        <div class="contact-form__content">
            <div class="contact-form__heading">
                <h2>お問い合せ</h2>
            </div>
            <form class="form">
                <div class="form__group">
                    <div class="form__group-title">
                        <span class="form__label--item">お名前</span>
                        <span class="form__label--required">※</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--text">
                            <input type="text" name="last_name" placeholder="例:山田" />
                            <input type="text" name="first_name" placeholder="例:太郎" />
                        </div>
                        <div class="form__error">
                            <!-- バリデーション実装の際記述 -->
                        </div>
                    </div>
                </div>
                <div class="form__group">
                    <div class="form__group-title">
                        <span class="form__label--item">性別</span>
                        <span class="form__label--required">※</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--radio">
                            <label>
                                <input type="radio" name="gender" value="男性" checked> 男性
                            </label>
                            <label>
                                <input type="radio" name="gender" value="女性"> 女性
                            </label>
                            <label>
                                <input type="radio" name="gender" value="その他"> その他
                            </label>
                        </div>
                        <div class="form__error">
                            <!-- バリデーション実装の際記述 -->
                        </div>
                    </div>
                </div>
                <div class="form__group">
                    <div class="form__group-title">
                        <span class="form__label--item">メールアドレス</span>
                        <span class="form__label--required">※</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--email">
                            <input type="email" name="email" placeholder="例:test@exampie.com" />
                        </div> 
                        <div class="form__error">
                            <!-- バリデーション実装の際記述 -->
                        </div>
                    </div>
                </div>
                <div class="form__group">
                    <div class="form__group-title">
                        <span class="form__label--item">電話番号</span>
                        <span class="form__label--required">※</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--tel">
                            <input type="tel" name="tel1" placeholder="080">
                            <span class="form__hyphen">-</span>
                            <input type="tel" name="tel2" placeholder="1234">
                            <span class="form__hyphen">-</span>
                            <input type="tel" name="tel3" placeholder="5678">
                        </div>
                        <div class="form__error">
                            <!-- バリデーション実装の際記述 -->
                        </div>
                    </div>
                </div>
                <div class="form__group">
                    <div class="form__group-title">
                        <span class="form__label--item">住所</span>
                        <span class="form__label--required">※</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--address">
                            <input type="text" name="address" placeholder="例:東京都渋谷区千駄ヶ谷1-2-3" />
                        </div>
                        <div class="form__error">
                            <!-- バリデーション実装の際記述 -->
                        </div>
                    </div>
                </div>
                <div class="form__group">
                    <div class="form__group-title">
                        <span class="form__label--item">建物名</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--building">
                            <input type="text" name="building_name" placeholder="例:千駄ヶ谷マンション101" />
                        </div>
                        <div class="form__error">
                            <!-- バリデーション実装の際記述 -->
                        </div>
                    </div>
                </div>
                <div class="form__group">
                    <div class="form__group-title">
                        <span class="form__label--item">お問い合わせの種類</span>
                        <span class="form__label--required">※</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--select">
                            <select name="inquiry_type">
                                <option value="" selected disabled>選択してください</option>
                                <option value="商品のお届けについて">商品のお届けについて</option>
                                <option value="商品の交換について">商品の交換について</option>
                                <option value="商品トラブル">商品トラブル</option>
                                <option value="ショップへのお問い合わせ">ショップへのお問い合わせ</option>
                                <option value="その他">その他</option>
                            </select>
                        </div>
                        <div class="form__error">
                            <!-- バリデーション実装の際記述 -->
                        </div>
                    </div>
                </div>
                <div class="form__group">
                    <div class="form__group-title">
                        <span class="form__label--item">お問い合わせ内容</span>
                        <span class="form__label--required">※</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--textarea">
                            <textarea name="inquiry_content" placeholder="お問い合わせ内容をこちらにご記載ください"></textarea>
                        </div>
                        <div class="form__error">
                            <!-- バリデーション実装の際記述 -->
                        </div>
                    </div>
                </div>
                <div class="form__button">
                    <button class="form__button-submit" type="submit">確認画面</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>