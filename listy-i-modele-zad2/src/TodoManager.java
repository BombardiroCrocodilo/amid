import javax.swing.*;
import java.awt.event.MouseAdapter;
import java.awt.event.MouseEvent;

public class TodoManager extends JFrame {

    private JPanel mainPanel;
    private JTextField taskInput;
    private JPanel topPanel;
    private JPanel bottomPanel;
    private JButton addButton;
    private JButton deleteButton;
    private JList<String> taskList;
    private JLabel counterLabel;
    private DefaultListModel<String> listModel;

    public TodoManager() {
        setContentPane(mainPanel);
        setTitle("Menedżer Zadań");
        setSize(450, 400);
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        setLocationRelativeTo(null);

        // Krok 1: Model
        listModel = new DefaultListModel<>();
        taskList.setModel(listModel);

        // Krok 2: Przycisk "Dodaj"
        addButton.addActionListener(e -> dodajZadanie());

        // Krok 3: Enter w polu tekstowym też dodaje
        taskInput.addActionListener(e -> dodajZadanie());

        // Krok 4: Przycisk "Usuń zaznaczone"
        deleteButton.addActionListener(e -> {
            int index = taskList.getSelectedIndex();
            if (index != -1) {
                listModel.remove(index);
                updateCounter();
            } else {
                JOptionPane.showMessageDialog(this,
                        "Zaznacz zadanie do usunięcia!",
                        "Uwaga", JOptionPane.WARNING_MESSAGE);
            }
        });

        // Krok 5: Usuwanie przez Double-Click
        taskList.addMouseListener(new MouseAdapter() {
            @Override
            public void mouseClicked(MouseEvent e) {
                if (e.getClickCount() == 2) {
                    int index = taskList.locationToIndex(e.getPoint());
                    if (index != -1) {
                        int confirm = JOptionPane.showConfirmDialog(
                                TodoManager.this,
                                "Usunąć: \"" + listModel.getElementAt(index) + "\"?",
                                "Potwierdzenie",
                                JOptionPane.YES_NO_OPTION
                        );
                        if (confirm == JOptionPane.YES_OPTION) {
                            listModel.remove(index);
                            updateCounter();
                        }
                    }
                }
            }
        });
    }

    // Metoda dodawania zadania (z walidacją)
    private void dodajZadanie() {
        String text = taskInput.getText().trim();
        if (text.isEmpty()) {
            JOptionPane.showMessageDialog(this,
                    "Zadanie nie może być puste!",
                    "Błąd", JOptionPane.ERROR_MESSAGE);
            return;
        }
        listModel.addElement(text);
        taskInput.setText("");
        taskInput.requestFocus();
        updateCounter();
    }

    // Metoda aktualizacji licznika
    private void updateCounter() {
        counterLabel.setText("Liczba zadań: " + listModel.getSize());
    }

    public static void main(String[] args) {
        SwingUtilities.invokeLater(() -> {
            TodoManager app = new TodoManager();
            app.setVisible(true);
        });
    }
}