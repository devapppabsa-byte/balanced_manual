<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="es">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="x-apple-disable-message-reformatting" />
  <meta name="format-detection" content="telephone=no,address=no,email=no,date=no,url=no" />
  <meta name="color-scheme" content="light" />
  <meta name="supported-color-schemes" content="light" />
  <title>Nueva publicación: {{ $titulo }}</title>
  <!--[if !mso]><!-->
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;700&family=League+Spartan:wght@600;700&display=swap" rel="stylesheet">
  <!--<![endif]-->
  <style type="text/css">
    /* Responsive */
    @media only screen and (max-width: 600px) {
      .container { width: 100% !important; max-width: 100% !important; }
      .px-32 { padding-left: 20px !important; padding-right: 20px !important; }
      .py-32 { padding-top: 24px !important; padding-bottom: 24px !important; }
      .h1-title { font-size: 22px !important; line-height: 28px !important; }
      .btn-cta { display: block !important; width: 100% !important; }
    }
    /* Animations */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(12px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes gradientShift {
      0%   { background-position: 0% 50%; }
      50%  { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    @keyframes pulse {
      0%   { box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.35); }
      70%  { box-shadow: 0 0 0 6px rgba(25, 135, 84, 0); }
      100% { box-shadow: 0 0 0 0 rgba(25, 135, 84, 0); }
    }
    .email-card { animation: fadeUp .7s cubic-bezier(.2,.8,.2,1) both; }
    .email-header { background-size: 200% 200%; animation: gradientShift 10s ease infinite; }
    .badge-dot { animation: pulse 2.4s ease-in-out infinite; }
    .cta { transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease; }
    .cta:hover { transform: translateY(-2px); background-color: #2f5aa2 !important; box-shadow: 0 10px 24px rgba(59,113,202,.45); }
    @media (prefers-reduced-motion: reduce) {
      .email-card, .email-header, .badge-dot, .cta { animation: none !important; transition: none !important; transform: none !important; }
    }
  </style>
  <!--[if mso]>
  <style>
    .fallback-font { font-family: Arial, sans-serif !important; }
  </style>
  <![endif]-->
</head>
<body style="margin:0;padding:0;background-color:#e9ecef;">
  <div style="display:none;font-size:1px;color:#e9ecef;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;mso-hide:all;">
    Nueva publicación en el muro de Balanced: {{ $titulo }}
  </div>
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#e9ecef">
    <tr>
      <td align="center" style="padding:24px 16px;">
        <table role="presentation" class="container" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;">
          <tr>
            <td>
              <table role="presentation" class="email-header" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#3b71ca" style="background-image:linear-gradient(135deg,#3b71ca 0%,#2f5aa2 100%);">
                <tr>
                  <td class="px-32" align="left" style="padding:28px 32px;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                      <tr>
                        <td style="padding-bottom:6px;">
                          <div class="fallback-font" style="font-family:'League Spartan','Segoe UI',Tahoma,Arial,sans-serif;font-size:11px;line-height:16px;letter-spacing:1.8px;text-transform:uppercase;color:#e2eaf7;">
                            NUEVA PUBLICACIÓN
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="fallback-font h1-title" style="font-family:'League Spartan','Segoe UI',Tahoma,Arial,sans-serif;font-size:26px;line-height:32px;font-weight:700;color:#ffffff;">
                            {{ $titulo }}
                          </div>
                          <div class="fallback-font" style="font-family:'Archivo','Segoe UI',Tahoma,Arial,sans-serif;font-size:12px;line-height:18px;color:#f1f5fb;margin-top:6px;">
                            Muro de Balanced
                          </div>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>

              <table role="presentation" class="email-card" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#ffffff" style="box-shadow:0 18px 40px rgba(33,37,41,.12);">
                <tr>
                  <td class="px-32 py-32" style="padding:32px;">
                    <div class="fallback-font" style="font-family:'Archivo','Segoe UI',Tahoma,Arial,sans-serif;font-size:20px;line-height:28px;font-weight:600;color:#212529;">
                      Hola{{ $nombre ? ', ' . $nombre : '' }}
                    </div>
                    <div class="fallback-font" style="font-family:'Archivo','Segoe UI',Tahoma,Arial,sans-serif;font-size:15px;line-height:24px;color:#4d4d4d;margin-top:10px;">
                      Se ha publicado algo nuevo en el muro de Balanced.
                    </div>

                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:18px;">
                      <tr>
                        <td style="border-left:4px solid #6782AE;background-color:#f8f9fa;padding:18px 20px;">
                          <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                            <tr>
                              <td>
                                <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                  <tr>
                                    <td style="vertical-align:middle;">
                                      <span class="badge-dot" style="display:inline-block;width:8px;height:8px;background-color:#198754;"></span>
                                    </td>
                                    <td style="padding-left:8px;">
                                      <div class="fallback-font" style="font-family:'Archivo','Segoe UI',Tahoma,Arial,sans-serif;font-size:11px;line-height:16px;letter-spacing:1.2px;text-transform:uppercase;color:#0f5132;">
                                        Nuevo
                                      </div>
                                    </td>
                                  </tr>
                                </table>
                              </td>
                            </tr>
                            <tr>
                              <td style="padding-top:10px;">
                                <div class="fallback-font" style="font-family:'League Spartan','Segoe UI',Tahoma,Arial,sans-serif;font-size:18px;line-height:26px;font-weight:700;color:#212529;">
                                  {{ $titulo }}
                                </div>
                              </td>
                            </tr>
                            @if($mensaje)
                            <tr>
                              <td style="padding-top:8px;">
                                <div class="fallback-font" style="font-family:'Archivo','Segoe UI',Tahoma,Arial,sans-serif;font-size:14px;line-height:22px;color:#4d4d4d;word-break:break-word;">
                                  {{ $mensaje }}
                                </div>
                              </td>
                            </tr>
                            @endif
                          </table>
                        </td>
                      </tr>
                    </table>

                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:26px;">
                      <tr>
                        <td align="center">
                          <!--[if mso]>
                          <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="{{ $url }}" style="height:48px;v-text-anchor:middle;width:240px;" arcsize="0%" stroke="f" fillcolor="#3b71ca">
                            <w:anchorlock/>
                            <center style="color:#ffffff;font-family:Arial,sans-serif;font-size:15px;font-weight:bold;">Ver publicación →</center>
                          </v:roundrect>
                          <![endif]-->
                          <!--[if !mso]><!-->
                          <a class="cta" href="{{ $url }}" target="_blank" style="display:inline-block;background-color:#3b71ca;color:#ffffff;text-decoration:none;padding:14px 28px;font-family:'Archivo','Segoe UI',Tahoma,Arial,sans-serif;font-size:15px;font-weight:600;line-height:20px;box-shadow:0 6px 16px rgba(59,113,202,.35);">
                            Ver publicación &rarr;
                          </a>
                          <!--<![endif]-->
                        </td>
                      </tr>
                    </table>

                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:18px;">
                      <tr>
                        <td align="center">
                          <a href="{{ $appUrl }}/perfil_usuario/notificaciones" target="_blank" style="font-family:'Archivo','Segoe UI',Tahoma,Arial,sans-serif;font-size:13px;line-height:18px;color:#1266f1;text-decoration:none;">
                            Ver todas mis notificaciones
                          </a>
                        </td>
                      </tr>
                    </table>

                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:26px;">
                      <tr>
                        <td style="border-top:1px solid #e9ecef;padding-top:16px;">
                          <div class="fallback-font" style="font-family:'Archivo','Segoe UI',Tahoma,Arial,sans-serif;font-size:12px;line-height:18px;color:#6c757d;text-align:center;">
                            Recibiste este correo porque tienes una cuenta registrada en Balanced.
                          </div>
                          <div class="fallback-font" style="font-family:'Archivo','Segoe UI',Tahoma,Arial,sans-serif;font-size:12px;line-height:18px;color:#6c757d;text-align:center;margin-top:4px;">
                            &copy; {{ $anio }} Balanced · By Arturo Resendiz
                          </div>
                          <div class="fallback-font" style="font-family:'Archivo','Segoe UI',Tahoma,Arial,sans-serif;font-size:12px;line-height:18px;color:#6c757d;text-align:center;margin-top:6px;">
                            <a href="{{ $appUrl }}" target="_blank" style="color:#1266f1;text-decoration:none;">Ir a Balanced</a>
                          </div>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
