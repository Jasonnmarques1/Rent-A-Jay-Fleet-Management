using System;
using System.Collections.Generic;
using System.Threading;
using MySql.Data.MySqlClient;

namespace RentAJay_GPS_Simulator
{
    class Program
    {
        // CONFIGURAÇÕES (Verifique a sua password!)
        static string connectionString = "";
        // Se tiver senha no XAMPP, coloque em Pwd=... (ex: Pwd=;)

        static void Main(string[] args)
        {
            Console.Title = "RENT-A-JAY :: SISTEMA DE NAVEGAÇÃO AUTÓNOMA";
            Console.ForegroundColor = ConsoleColor.Green;
            Console.WriteLine(">>> INICIANDO SAT LINK...");
            Console.WriteLine(">>> DETETANDO VEÍCULOS EM MISSÃO ('em_uso')...");
            Console.WriteLine("------------------------------------------------");

            Random rnd = new Random();

            while (true)
            {
                try
                {
                    using (MySqlConnection conn = new MySqlConnection(connectionString))
                    {
                        conn.Open();

                        // 1. Buscar apenas os IDs dos carros que estão "em_uso"
                        List<int> carrosEmMovimento = new List<int>();
                        string sqlBusca = "SELECT id FROM vehicles WHERE disponibilidade = 'em_uso'";

                        using (MySqlCommand cmd = new MySqlCommand(sqlBusca, conn))
                        {
                            using (MySqlDataReader reader = cmd.ExecuteReader())
                            {
                                while (reader.Read())
                                {
                                    carrosEmMovimento.Add(reader.GetInt32("id"));
                                }
                            }
                        }

                        // Se não houver carros a andar, avisa
                        if (carrosEmMovimento.Count == 0)
                        {
                            Console.ForegroundColor = ConsoleColor.Yellow;
                            Console.WriteLine($"[{DateTime.Now.ToLongTimeString()}] Nenhum carro 'em_uso'. A frota está parada.");
                        }
                        else
                        {
                            Console.ForegroundColor = ConsoleColor.Cyan;
                            Console.WriteLine($"[{DateTime.Now.ToLongTimeString()}] Movendo {carrosEmMovimento.Count} veículos...");

                            // 2. Mover cada carro encontrado
                            foreach (int idCarro in carrosEmMovimento)
                            {
                                // Gera movimento aleatório pequeno
                                double moveLat = (rnd.NextDouble() - 0.5) * 0.0015;
                                double moveLon = (rnd.NextDouble() - 0.5) * 0.0015;

                                // Atualiza a posição na tabela gps_logs somando ao valor atual
                                string sqlUpdate = @"UPDATE gps_logs 
                                                     SET latitude = latitude + @lat, 
                                                         longitude = longitude + @lon,
                                                         timestamp = NOW()
                                                     WHERE vehicle_id = @id";

                                using (MySqlCommand cmdUpdate = new MySqlCommand(sqlUpdate, conn))
                                {
                                    cmdUpdate.Parameters.AddWithValue("@lat", moveLat);
                                    cmdUpdate.Parameters.AddWithValue("@lon", moveLon);
                                    cmdUpdate.Parameters.AddWithValue("@id", idCarro);
                                    cmdUpdate.ExecuteNonQuery();
                                }
                            }
                        }
                    }
                }
                catch (Exception ex)
                {
                    Console.ForegroundColor = ConsoleColor.Red;
                    Console.WriteLine("ERRO: " + ex.Message);
                }

                // Espera 2 segundos (efeito mais fluido)
                Thread.Sleep(2000);
            }
        }
    }
}