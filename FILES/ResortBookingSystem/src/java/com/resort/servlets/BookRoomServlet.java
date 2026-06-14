package com.resort.servlets;

import com.resort.utils.DBConnection;
import java.io.IOException;
import java.sql.Connection;
import java.sql.PreparedStatement;
import javax.servlet.ServletException;
import javax.servlet.annotation.WebServlet;
import javax.servlet.http.HttpServlet;
import javax.servlet.http.HttpServletRequest;
import javax.servlet.http.HttpServletResponse;

@WebServlet("/BookRoomServlet")
public class BookRoomServlet extends HttpServlet {
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {
        int userID = Integer.parseInt(request.getParameter("user_id"));
        int roomID = Integer.parseInt(request.getParameter("room_id"));
        String checkInDate = request.getParameter("check_in");
        String checkOutDate = request.getParameter("check_out");
        String paymentMethod = request.getParameter("payment_method");

        try (Connection conn = DBConnection.getConnection()) {
            String sql = "INSERT INTO Bookings (UserID, RoomID, CheckInDate, CheckOutDate, PaymentMethod) VALUES (?, ?, ?, ?, ?)";
            PreparedStatement stmt = conn.prepareStatement(sql);
            stmt.setInt(1, userID);
            stmt.setInt(2, roomID);
            stmt.setString(3, checkInDate);
            stmt.setString(4, checkOutDate);
            stmt.setString(5, paymentMethod);

            int rows = stmt.executeUpdate();
            if (rows > 0) {
                // Update room availability after booking
                String updateRoom = "UPDATE Rooms SET Availability = 0 WHERE RoomID = ?";
                PreparedStatement updateStmt = conn.prepareStatement(updateRoom);
                updateStmt.setInt(1, roomID);
                updateStmt.executeUpdate();

                response.sendRedirect("booking_success.jsp"); // Redirect to success page
            } else {
                response.getWriter().println("Booking failed.");
            }
        } catch (Exception e) {
            e.printStackTrace();
            response.getWriter().println("Error: " + e.getMessage());
        }
    }
}
