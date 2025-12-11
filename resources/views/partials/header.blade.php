<header style="background-color: #333; color: white; padding: 20px 0;">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 40px; height: 40px; background-color: #ff6b6b; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 20px;">
                L
            </div>
            <h1 style="font-size: 24px;">Laravel App</h1>
        </div>
        <nav>
            <ul style="list-style: none; display: flex; gap: 20px;">
                <li><a href="{{ route('home') }}" style="color: white; text-decoration: none;">Главная</a></li>
                <li><a href="{{ route('form.show') }}" style="color: white; text-decoration: none;">Форма</a></li>
                <li><a href="{{ route('data.index') }}" style="color: white; text-decoration: none;">Данные</a></li>
            </ul>
        </nav>
    </div>
</header>
