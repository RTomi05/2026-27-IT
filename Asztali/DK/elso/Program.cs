namespace elso
{
    class Program
    {
        static void Main(string[] args)
        {
            //Console.WriteLine("Hello, World!");

            string nev = "Tomi";
            int szuletesiEv = 2007;
            int aktualisEv = 2026;

            // Számolás változókkal:
            int eletkor = aktualisEv - szuletesiEv;

            // Kiíratás (szöveg és változók összefűzése a + jellel):
            Console.WriteLine("Szia " + nev + "! Te idén " + eletkor + " éves vagy.");
            /*
            Console.Write("Add meg a doga eredményt: ");
            int dogaEredmeny = int.Parse(Console.ReadLine());
            if (dogaEredmeny >= 80)
            {
                Console.WriteLine("Jeles");
            }
            else if (dogaEredmeny >= 60)
            {
                Console.WriteLine("Jó");
            }
            else if (dogaEredmeny >= 40)
            {
                Console.WriteLine("Közepes");
            }
            else if (dogaEredmeny >= 25)
            {
                Console.WriteLine("Elégséges");
            }
            else
            {
                Console.WriteLine("Elégtelen");
            }
            */

            Console.Write("Adj meg egy egész számot: ");
            int egeszSzam = int.Parse(Console.ReadLine());
            if(egeszSzam  == 0)
            {
                Console.WriteLine("A szám nulla.");
            }
            else if (egeszSzam % 2 == 0 && egeszSzam != 0)
            {
                Console.WriteLine("A szám páros.");
            }
            else
            {
                Console.WriteLine("A szám páratlan.");
            }

            int osszeg = 0;
            for(int i = 1; i <= 100; i++)
            {
                osszeg += i;
            }
            Console.WriteLine("Az összeg: " + osszeg);

            List<int> szamok = new List<int>();
            szamok.Add(13);
            szamok.Add(20);
            szamok.Add(4);
            szamok.Add(58);
            Console.WriteLine("A lista első eleme: " + szamok[0]);
            Console.WriteLine("A lista elemszáma: " + szamok.Count());
            Console.WriteLine("A lista utolsó eleme: " + szamok[szamok.Count() - 1]);

            // 1. módszer: for ciklussal (0-tól indul, és kisebb mint a .Count!)
            for (int i = 0; i < szamok.Count; i++)
            {
                Console.WriteLine((i + 1) + ". elem: " + szamok[i]);
            }

            // 2. módszer: foreach ciklussal (egyszerűbb, ha nem kell a sorszám)
            foreach (int pont in szamok)
            {
                Console.WriteLine("Pontszám: " + pont);
            }

            List<int> homersekletek = new List<int>();
            homersekletek.Add(-2);
            homersekletek.Add(0);
            homersekletek.Add(5);
            homersekletek.Add(6);
            homersekletek.Add(8);
            homersekletek.Add(-5);

            int fagyosNapok = 0;

            foreach(int homerseklet in homersekletek)
            {
                if(homerseklet < 0)
                {
                    fagyosNapok++;
                }
            }
            Console.WriteLine("Fagyos napok száma: " + fagyosNapok);
        }
    }
}
