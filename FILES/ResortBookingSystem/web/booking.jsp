<form action="BookRoomServlet" method="post">
    User ID: <input type="text" name="user_id" required><br>
    Room ID: <input type="text" name="room_id" required><br>
    Check-in Date: <input type="date" name="check_in" required><br>
    Check-out Date: <input type="date" name="check_out" required><br>
    Payment Method: 
    <select name="payment_method">
        <option value="UPI">UPI</option>
        <option value="Credit Card">Credit Card</option>
        <option value="Debit Card">Debit Card</option>
    </select><br>
    <button type="submit">Book Now</button>
</form>
