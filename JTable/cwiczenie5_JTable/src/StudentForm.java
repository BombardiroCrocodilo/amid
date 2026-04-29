import javax.swing.*;
import java.util.ArrayList;
import java.util.List;


public class StudentForm {
    private JPanel mainPanel;
    private JTable studenttable;

    private StudentTableModel model;
    private List <Student> studentList;

    public StudentForm() {
        studentList = new ArrayList<>();
        studentList.add(new Student("Michał", "Szymański", 69));
        studentList.add(new Student("Weronika", "Lewandowska", 13));
        studentList.add(new Student("Wiktor", "Szczurek", 29));

        model = new StudentTableModel(studentList);

        studenttable.setModel(model);

        setContentPane(mainPanel);
        setTitle("System obsługi studentów");
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        pack();
        setLocationRelativeTo(null);
    }

    public  static void main(String[] args) {
        SwingUtilities.invokeLater(() -> {
            new StudentForm().setVisible(true);
        });
    }

}
