using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;
using CrystalDecisions.CrystalReports.Engine;
using CrystalDecisions.Shared;
using System.Data.Odbc; // Necesario si usas Odbc
using System.Net.Mail;
using System.Net;
using System.IO;

namespace MiImpresorCrystal
{
    public partial class MiImpresorCrystal : Form
    {
        // Nota: Asume que FormViewer, dtpFechaDesde, dtpFechaHasta, y SetDBLogonForReport (definido abajo) existen.

        public MiImpresorCrystal()
        {
            InitializeComponent();

            dtpFechaDesde.Value = DateTime.Today;
            dtpFechaHasta.Value = DateTime.Today;
        }

        private void btnImprimir_Click(object sender, EventArgs e)
        {
            ReportDocument reporte = new ReportDocument();

            // 2. Definir la ruta del reporte (.rpt)
            string rutaReporte = @"C:\laragon\www\Gym\reporte\CuadreCaja.rpt";

            // 3. Obtener los valores de las fechas de los controles DateTimePicker
            DateTime fechaDesde = dtpFechaDesde.Value.Date;
            DateTime fechaHasta = dtpFechaHasta.Value.Date;

            // Definir la ruta del PDF de salida (MISMA RUTA QUE SE USA EN Email)
            string rutaPDF = @"C:\laragon\www\Gym\reporte\CuadreDeCaja\CuadreDeCaja.pdf";

            try
            {
                // Cargar el archivo .rpt
                reporte.Load(rutaReporte);

                // ***************************************************************
                // 1. CONFIGURACIÓN DE CONEXIÓN ODBC (EN EL EVENTO CLICK)
                // ***************************************************************
                ConnectionInfo connInfo = new ConnectionInfo();
                connInfo.ServerName = "Gym"; // DSN: Nombre exacto de la fuente de datos ODBC.
                connInfo.UserID = "root";
                connInfo.Password = "";
                connInfo.Type = CrystalDecisions.Shared.ConnectionInfoType.CRQE; // IMPORTANTE: Establecer el tipo de conexión como ODBC

                // Aplicar esta información a todas las tablas y sub-reportes
                SetDBLogonForReport(connInfo, reporte);
                // ***************************************************************

                // 4. Pasar los parámetros de fecha al reporte
                reporte.SetParameterValue("FechaD", fechaDesde);
                reporte.SetParameterValue("FechaH", fechaHasta);

                // ***************************************************************
                // 5. GENERAR Y GUARDAR EL REPORTE COMO ARCHIVO PDF
                // ***************************************************************

                // 5.1. Asegurarse de que el directorio exista
                string directorio = Path.GetDirectoryName(rutaPDF);
                if (!Directory.Exists(directorio))
                {
                    Directory.CreateDirectory(directorio);
                }

                // 5.2. Definir las opciones de exportación como PDF
                ExportOptions exportOpts = new ExportOptions();
                DiskFileDestinationOptions diskOpts = new DiskFileDestinationOptions();
                PdfRtfWordFormatOptions pdfFormatOpts = new PdfRtfWordFormatOptions();

                diskOpts.DiskFileName = rutaPDF;
                exportOpts = reporte.ExportOptions;
                exportOpts.ExportDestinationType = ExportDestinationType.DiskFile;
                exportOpts.ExportFormatType = ExportFormatType.PortableDocFormat; // Formato PDF
                exportOpts.DestinationOptions = diskOpts;
                exportOpts.FormatOptions = pdfFormatOpts;

                // 5.3. Realizar la exportación
                reporte.Export();

                // ***************************************************************
                // 5.4. LLAMADA PARA ENVIAR EL CORREO ELECTRÓNICO
                // ***************************************************************
                this.EnviarReportePorEmail(rutaPDF);

                // ***************************************************************
                // 6. MOSTRAR EL REPORTE POR PANTALLA
                // ***************************************************************
                FormViewer visor = new FormViewer(); // Asume que esta clase existe
                visor.crystalReportViewer1.ReportSource = reporte; // Asigna el ReportDocument al control Viewer
                visor.ShowDialog(); // Muestra el formulario como un diálogo modal

                MessageBox.Show("El reporte Cuadre de Caja se ha generado y mostrado en pantalla.", "Proceso Finalizado", MessageBoxButtons.OK, MessageBoxIcon.Information);
            }
            catch (Exception ex)
            {
                MessageBox.Show("Error al intentar procesar el reporte:\n" + ex.Message, "Error de Proceso", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
            finally
            {
                // 7. Liberar recursos
                reporte.Close();
                reporte.Dispose();
            }
        }

        // ------------------------------------------------------------------
        // MÉTODO AUXILIAR PARA APLICAR LAS CREDENCIALES A LAS TABLAS
        // ------------------------------------------------------------------
        private void SetDBLogonForReport(ConnectionInfo connectionInfo, ReportDocument reportDocument)
        {
            Tables tables = reportDocument.Database.Tables;
            foreach (CrystalDecisions.CrystalReports.Engine.Table table in tables)
            {
                TableLogOnInfo tableLogOnInfo = table.LogOnInfo;
                tableLogOnInfo.ConnectionInfo = connectionInfo;
                table.ApplyLogOnInfo(tableLogOnInfo);
            }
        }

        private void MiImpresorCrystal_Load(object sender, EventArgs e)
        {
            // Lógica de carga del formulario si es necesaria
        }

        // ------------------------------------------------------------------
        // MÉTODO AUXILIAR PARA LEER CLAVE=VALOR DE UN ARCHIVO
        // ------------------------------------------------------------------
        private Dictionary<string, string> LeerConfiguracion(string rutaArchivo)
        {
            Dictionary<string, string> config = new Dictionary<string, string>();
            try
            {
                if (File.Exists(rutaArchivo))
                {
                    string[] lineas = File.ReadAllLines(rutaArchivo);
                    foreach (string linea in lineas)
                    {
                        // Ignorar líneas vacías o comentarios
                        if (string.IsNullOrWhiteSpace(linea) || linea.StartsWith("//") || linea.StartsWith("#"))
                        {
                            continue;
                        }

                        // Dividir la línea por el primer signo '='
                        string[] partes = linea.Split(new char[] { '=' }, 2);
                        if (partes.Length == 2)
                        {
                            string clave = partes[0].Trim().ToUpper(); // Convertir a mayúsculas para asegurar coincidencia
                            string valor = partes[1].Trim();
                            config[clave] = valor;
                        }
                    }
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show("Error al leer el archivo de configuración:\n" + ex.Message, "Error de Lectura", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
            return config;
        }


        // ------------------------------------------------------------------
        // MÉTODO PARA ENVIAR EL REPORTE POR EMAIL (CON CORRECCIÓN DE HOST)
        // ------------------------------------------------------------------
        private void EnviarReportePorEmail(string rutaAdjunto)
        {
            // Rutas de archivos (Ajustadas a C:\laragon\www\Gym\reporte\CuadreDeCaja\)
            string rutaListaEmails = @"C:\laragon\www\Gym\reporte\CuadreDeCaja\ListaEmail.txt";
            string rutaConfigSMTP = @"C:\laragon\www\Gym\reporte\CuadreDeCaja\DatosSMTP.txt";

            string destinatarios = "";

            // Variables para la configuración SMTP
            string host = "";
            int port = 0;
            string emailOrigen = "";
            string password = "";
            bool enableSsl = true;
            string portString = ""; // Auxiliar para leer el puerto

            try
            {
                // 1. LECTURA DE LA CONFIGURACIÓN SMTP
                Dictionary<string, string> smtpConfig = LeerConfiguracion(rutaConfigSMTP);

                // Validación de campos requeridos
                if (!smtpConfig.TryGetValue("HOST", out host) ||
          !smtpConfig.TryGetValue("EMAILORIGEN", out emailOrigen) ||
          !smtpConfig.TryGetValue("PASSWORD", out password) ||
          !smtpConfig.TryGetValue("PORT", out portString) ||
          !int.TryParse(portString, out port) || // Convertir el string del puerto a entero
                    port == 0) // Validar que el puerto sea válido
                {
                    MessageBox.Show("Error de configuración SMTP: Faltan o son inválidos los valores HOST, PORT, EMAILORIGEN o PASSWORD en el archivo.",
                            "Error de Configuración", MessageBoxButtons.OK, MessageBoxIcon.Error);
                    return;
                }

                // ***************************************************************
                // CORRECCIÓN IMPLEMENTADA:
                // Eliminar el prefijo 'ssl://' o 'tcp://' o similar, dejando solo el dominio.
                // ***************************************************************
                if (host.Contains("://"))
                {
                    host = host.Substring(host.IndexOf("://") + 3);
                }
                // ***************************************************************


                // 2. LECTURA DE LA LISTA DE DESTINATARIOS
                if (File.Exists(rutaListaEmails))
                {
                    destinatarios = File.ReadAllText(rutaListaEmails).Trim();
                }
                else
                {
                    MessageBox.Show("Advertencia: El archivo de lista de correos no se encontró en: " + rutaListaEmails,
                            "Error de Configuración", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                    return;
                }

                if (string.IsNullOrEmpty(destinatarios))
                {
                    MessageBox.Show("Advertencia: La lista de correos está vacía.",
                            "Advertencia de Correo", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                    return;
                }

                // 3. CONFIGURACIÓN Y ENVÍO DEL CORREO
                // Usamos el host limpio y el puerto 465, EnableSsl = true
                SmtpClient smtp = new SmtpClient(host, port)
                {
                    Credentials = new NetworkCredential(emailOrigen, password),
                    EnableSsl = enableSsl, // Es TRUE para el puerto 465
                    Timeout = 20000 // Opcional: Aumentar el tiempo de espera
                };

                MailMessage mail = new MailMessage();
                mail.From = new MailAddress(emailOrigen, "Sistema de Reportes Gym");
                mail.To.Add(destinatarios);
                mail.Subject = "Reporte de Cuadre de Caja (" + DateTime.Now.ToShortDateString() + ")";
                mail.Body = "Estimados,\n\nAdjunto encontrarán el reporte de Cuadre de Caja generado para las fechas especificadas.\n\nSaludos.";
                mail.IsBodyHtml = false;

                Attachment data = new Attachment(rutaAdjunto, System.Net.Mime.MediaTypeNames.Application.Pdf);
                mail.Attachments.Add(data);

                smtp.Send(mail);

                // MessageBox.Show("El reporte ha sido enviado por correo electrónico a:\n" + destinatarios, "Envío Exitoso", MessageBoxButtons.OK, MessageBoxIcon.Information);
            }
            catch (SmtpException smtpEx)
            {
                // Manejo más detallado de errores SMTP para diagnosticar problemas de conexión/autenticación
                string errorDetallado = $"Error al enviar correo. Código: {smtpEx.StatusCode}. Mensaje: {smtpEx.Message}";
                MessageBox.Show("Error de smtp:\n" + errorDetallado, "Error de Correo SMTP", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
            catch (Exception ex)
            {
                MessageBox.Show("Error de smtp: " + ex.Message, "Error de SMTP", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }
    }
}
