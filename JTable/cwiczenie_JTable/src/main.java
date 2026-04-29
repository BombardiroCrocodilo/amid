import javax.swing.*;
import javax.swing.table.DefaultTableModel;
import java.awt.*;


class Item {
    private int id;
    private String name;
    private int quantity;
    private String category;

    public Item(int id, String name, int quantity, String category) {
        this.id = id;
        this.name = name;
        this.quantity = quantity;
        this.category = category;
    }


    public Object[] toArray() {
        return new Object[]{id, name, quantity, category};
    }
}

public class main extends JFrame {
    private JTextField txtId, txtName, txtQuantity, txtCategory;
    private JTable table;
    private DefaultTableModel tableModel;

    public main() {

        setTitle("System Zarządzania Magazynem");
        setSize(800, 400);
        setDefaultCloseOperation(EXIT_ON_CLOSE);
        setLocationRelativeTo(null);
        setLayout(new BorderLayout(10, 10));


        JPanel formPanel = new JPanel(new GridLayout(5, 2, 5, 5));
        formPanel.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));

        formPanel.add(new JLabel("ID:"));
        txtId = new JTextField();
        formPanel.add(txtId);

        formPanel.add(new JLabel("Nazwa:"));
        txtName = new JTextField();
        formPanel.add(txtName);

        formPanel.add(new JLabel("Ilość:"));
        txtQuantity = new JTextField();
        formPanel.add(txtQuantity);

        formPanel.add(new JLabel("Kategoria:"));
        txtCategory = new JTextField();
        formPanel.add(txtCategory);

        JButton btnAdd = new JButton("Dodaj Produkt");
        formPanel.add(btnAdd);

        JButton btnDelete = new JButton("Usuń zaznaczone");
        formPanel.add(btnDelete);

        add(formPanel, BorderLayout.WEST);


        String[] columns = {"ID", "Nazwa", "Ilość", "Kategoria"};
        tableModel = new DefaultTableModel(columns, 0);
        table = new JTable(tableModel);
        JScrollPane scrollPane = new JScrollPane(table);
        add(scrollPane, BorderLayout.CENTER);


        btnAdd.addActionListener(e -> {
            try {
                int id = Integer.parseInt(txtId.getText());
                String name = txtName.getText();
                int quantity = Integer.parseInt(txtQuantity.getText());
                String category = txtCategory.getText();

                if (name.isEmpty() || category.isEmpty()) {
                    throw new Exception("Pola nie mogą być puste!");
                }

                Item newItem = new Item(id, name, quantity, category);
                tableModel.addRow(newItem.toArray());


                clearFields();

            } catch (NumberFormatException ex) {
                JOptionPane.showMessageDialog(this, "Błąd: Ilość i ID muszą być liczbami!", "Błąd walidacji", JOptionPane.ERROR_MESSAGE);
            } catch (Exception ex) {
                JOptionPane.showMessageDialog(this, ex.getMessage(), "Błąd", JOptionPane.WARNING_MESSAGE);
            }
        });


        btnDelete.addActionListener(e -> {
            int selectedRow = table.getSelectedRow();
            if (selectedRow != -1) {
                tableModel.removeRow(selectedRow);
            } else {
                JOptionPane.showMessageDialog(this, "Wybierz wiersz z tabeli do usunięcia!");
            }
        });

    }

    private void clearFields() {
        txtId.setText("");
        txtName.setText("");
        txtQuantity.setText("");
        txtCategory.setText("");
    }

    public static void main(String[] args) {
        SwingUtilities.invokeLater(() -> new main().setVisible(true));
    }
}


