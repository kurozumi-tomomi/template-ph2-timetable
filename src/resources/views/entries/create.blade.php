<h1>授業登録</h1>

<form action="/entries" method="POST">
    @csrf

    <label>曜日</label>
    <select name="day" required>
        <option value="1">月曜日</option>
        <option value="2">火曜日</option>
        <option value="3">水曜日</option>
        <option value="4">木曜日</option>
        <option value="5">金曜日</option>
    </select>

    <label>時限</label>
    <input type="number" name="period" required>

    <label>授業名</label>
    <input type="text" name="title" required>

    <label>教室</label>
    <input type="text" name="room">

    <button type="submit">登録する</button>
</form>