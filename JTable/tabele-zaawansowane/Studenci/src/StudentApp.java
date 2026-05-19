import javax.swing.*;
import java.util.ArrayList;
import java.util.List;

public class StudentApp extends JFrame {
    private JPanel mainPanel;
    private JTable studentTable;

    public StudentApp() {
        // 1. Przygotowanie danych testowych
        List<Student> studentList = new ArrayList<>();
        studentList.add(new Student("Jan", "Kowalski", 4));
        studentList.add(new Student("Anna", "Nowak", 5));
        studentList.add(new Student("Piotr", "Zieliński", 3));

        // 2. Tworzenie i przypisanie modelu
        StudentTableModel model = new StudentTableModel(studentList);
        studentTable.setModel(model);

        // 3. Konfiguracja okna
        this.add(mainPanel);
        this.setTitle("Lista Studentów");
        this.pack(); // Dopasuj rozmiar do zawartości
        this.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
    }

    public static void main(String[] args) {
        StudentApp app = new StudentApp();
        app.setVisible(true);
    }
}