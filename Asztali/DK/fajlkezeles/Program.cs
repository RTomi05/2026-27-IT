namespace fajlkezeles
{
    internal class Program
    {
        static void Main(string[] args)
        {
            string sor = "Kovács Anna;11.A;4.85";

            /*
            // Szétvágjuk a pontosvesszők mentén:
            string[] eredmenyek = sor.Split(';');
            //Console.WriteLine(darabok[0]);
            string nev = eredmenyek[0];
            string osztaly = eredmenyek[1];
            string atlagS = eredmenyek[2];
            double atlag = Convert.ToDouble(atlagS.Replace('.', ','));
            Console.WriteLine(nev + " (" + osztaly + ") átlaga: " + atlag);
            */
            // Beolvassuk az összes sort egy tömbbe:
            string[] sorok = File.ReadAllLines("probaAdat.txt");

            // Végigmegyünk a sorokon (1-től indulunk, ha a 0. sor csak fejléc, pl. "Nev;Osztaly;Atlag"):
            for (int i = 1; i < sorok.Length; i++)
            {
                string[] darabok = sorok[i].Split(';');
                string nev = darabok[0];
                double atlag = Convert.ToDouble(darabok[1]);
                Console.WriteLine(nev + " -> " + atlag);
            }
        }
    }
}
