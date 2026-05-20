import javax.swing.*;

public class ShoppingListApp extends JFrame {

    private JTextField itemInput;
    private JButton addButton;
    private JButton deleteButton;
    private JList<String> itemsList;
    private JPanel mainPanel;
    private DefaultListModel<String> listModel;

    public ShoppingListApp() {
        setContentPane(mainPanel);
        setTitle("Lista Zakupów");
        setSize(400, 350);
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        setLocationRelativeTo(null);

        listModel = new DefaultListModel<>();
        itemsList.setModel(listModel);


        addButton.addActionListener(e -> {
            String text = itemInput.getText().trim();
            if (!text.isEmpty()) {
                listModel.addElement(text);
                itemInput.setText("");
            }
        });


        deleteButton.addActionListener(e -> {
            int index = itemsList.getSelectedIndex();
            if (index != -1) {
                listModel.remove(index);
            } else {
                JOptionPane.showMessageDialog(this,
                        "Zaznacz element!", "Uwaga",
                        JOptionPane.WARNING_MESSAGE);
            }
        });
    }

    public static void main(String[] args) {
        SwingUtilities.invokeLater(() -> {
            ShoppingListApp app = new ShoppingListApp();
            app.setVisible(true);
        });
    }
}