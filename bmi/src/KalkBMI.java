import javax.swing.*;

public class KalkBMI extends JFrame {
    private JPanel KalkulatorBmi;
    private JTextField wzrostTextField;
    private JButton obliczButton;
    private JLabel BMI;
    private JLabel tekst1;
    private JLabel tekst2;
    private JTextField wagaTextField;

    public KalkBMI() {
        setContentPane(KalkulatorBmi);
        setTitle("Kalkulator BMI");
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        setSize(500, 500);
        setVisible(true);
        obliczButton.addActionListener(e -> {
           try {
               double waga = Double.parseDouble(wagaTextField.getText());
               double wzrost = Double.parseDouble(wzrostTextField.getText());
               double wzrostM = wzrost / 100;
               double bmi = waga / (wzrostM * wzrostM);
               double bmiz = Math.round(bmi * 100) / 100;
               BMI.setText("Wynik BMI: " + bmiz);
           }catch (NumberFormatException ex){
               BMI.setText("Wynik: Podaj poprawnie liczby!");
           }
        });

    }
    public static void main(String[] args) {
        new KalkBMI();
    }
}
