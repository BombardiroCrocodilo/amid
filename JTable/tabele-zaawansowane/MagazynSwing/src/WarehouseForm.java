import javax.swing.*;
import java.awt.*;
import java.util.ArrayList;

public class WarehouseForm extends JFrame {
    private JPanel mainPanel;
    private JTextField nameField;
    private JTextField qtyField;
    private JTextField catField;
    private JButton addButton;
    private JButton deleteButton;
    private JTable inventoryTable;
    private JScrollPane scrollPane;

    private ItemTableModel model;
    private int nextId = 1;

    public WarehouseForm() {

        model = new ItemTableModel();
        inventoryTable.setModel(model);


        addButton.addActionListener(e -> {
            try {
                String name = nameField.getText();
                int qty = Integer.parseInt(qtyField.getText());
                String cat = catField.getText();

                if (!name.isEmpty() && !cat.isEmpty()) {
                    model.addItem(new Item(nextId++, name, qty, cat));

                    nameField.setText("");
                    qtyField.setText("");
                    catField.setText("");
                } else {
                    JOptionPane.showMessageDialog(this, "Wypełnij wszystkie pola!");
                }
            } catch (NumberFormatException ex) {

                JOptionPane.showMessageDialog(this, "Ilość musi być liczbą całkowitą!", "Błąd", JOptionPane.ERROR_MESSAGE);
            }
        });


        deleteButton.addActionListener(e -> {
            int selected = inventoryTable.getSelectedRow();
            if (selected != -1) {
                model.removeItem(selected);
            } else {
                JOptionPane.showMessageDialog(this, "Proszę najpierw zaznaczyć produkt w tabeli.");
            }
        });


        this.add(mainPanel);
        this.setTitle("System Magazynowy");
        this.setSize(800, 500);
        this.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        this.setLocationRelativeTo(null);
    }

    public static void main(String[] args) {

        SwingUtilities.invokeLater(() -> {
            WarehouseForm frame = new WarehouseForm();
            frame.setVisible(true);
        });
    }
}