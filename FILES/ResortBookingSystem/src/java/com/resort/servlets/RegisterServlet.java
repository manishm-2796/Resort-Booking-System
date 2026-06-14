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

@WebServlet("/RegisterServlet")
public class RegisterServlet extends HttpServlet {
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {
        String firstName = request.getParameter("first_name");
        String lastName = request.getParameter("last_name");
        String email = request.getParameter("email");
        String password = request.getParameter("password");
        String contactNumber = request.getParameter("contact_number");
        String aadharNo = request.getParameter("aadhar_no");
        int noOfPersons = Integer.parseInt(request.getParameter("no_of_persons"));

        try (Connection conn = DBConnection.getConnection()) {
            String sql = "INSERT INTO Users (FirstName, LastName, Email, Password, ContactNumber, AadharNo, NoOfPersons) VALUES (?, ?, ?, ?, ?, ?, ?)";
            PreparedStatement stmt = conn.prepareStatement(sql);
            stmt.setString(1, firstName);
            stmt.setString(2, lastName);
            stmt.setString(3, email);
            stmt.setString(4, password);
            stmt.setString(5, contactNumber);
            stmt.setString(6, aadharNo);
            stmt.setInt(7, noOfPersons);

            int rows = stmt.executeUpdate();
            if (rows > 0) {
                response.sendRedirect("register_success.jsp");
            } else {
                response.getWriter().println("Registration failed.");
            }
        } catch (Exception e) {
            e.printStackTrace();
            response.getWriter().println("Error: " + e.getMessage());
        }
    }
}
