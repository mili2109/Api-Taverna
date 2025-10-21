<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Estoque - Taverna</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            color: #e0e0e0;
            min-height: 100vh;
            padding: 30px;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .card {
            background: rgba(25, 25, 35, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .header {
            background: linear-gradient(135deg, #3498db 0%, #2c3e50 100%);
            padding: 30px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            color: white;
            letter-spacing: 0.5px;
        }
        
        .header p {
            font-size: 16px;
            opacity: 0.9;
            color: rgba(255, 255, 255, 0.8);
        }
        
        .content {
            padding: 30px;
        }
        
        .info-geral {
            background: rgba(30, 30, 45, 0.7);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .info-geral h2 {
            font-size: 20px;
            margin-bottom: 20px;
            color: #3498db;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .info-geral h2::before {
            content: "📊";
            margin-right: 10px;
            font-size: 24px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-item {
            background: rgba(40, 40, 60, 0.7);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .info-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .info-label {
            font-size: 14px;
            color: #aaa;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .info-value {
            font-size: 24px;
            font-weight: 700;
            color: #fff;
        }
        
        .valor-total .info-value {
            color: #2ecc71;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        th {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 16px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #3498db;
        }
        
        td {
            padding: 14px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 14px;
        }
        
        tbody tr {
            transition: background-color 0.3s ease;
            background: rgba(40, 40, 60, 0.5);
        }
        
        tbody tr:nth-child(even) {
            background: rgba(45, 45, 65, 0.5);
        }
        
        tbody tr:hover {
            background: rgba(60, 60, 80, 0.7);
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .baixo-estoque {
            background: rgba(255, 193, 7, 0.1) !important;
            border-left: 4px solid #ffc107;
        }
        
        .sem-estoque {
            background: rgba(220, 53, 69, 0.1) !important;
            border-left: 4px solid #dc3545;
        }
        
        .status-normal {
            color: #2ecc71;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }
        
        .status-normal::before {
            content: "●";
            margin-right: 6px;
            font-size: 12px;
        }
        
        .status-baixo {
            color: #ffc107;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }
        
        .status-baixo::before {
            content: "●";
            margin-right: 6px;
            font-size: 12px;
        }
        
        .status-sem {
            color: #dc3545;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }
        
        .status-sem::before {
            content: "●";
            margin-right: 6px;
            font-size: 12px;
        }
        
        tfoot tr {
            background: rgba(30, 30, 45, 0.9) !important;
        }
        
        tfoot td {
            font-weight: 700;
            font-size: 16px;
            padding: 18px 15px;
            color: #fff;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 14px;
            color: #aaa;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }
        
        .logo-icon {
            font-size: 24px;
            margin-right: 10px;
            color: #3498db;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .header h1 {
                font-size: 26px;
            }
            
            .content {
                padding: 20px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            th, td {
                padding: 12px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>Relatório de Estoque - Taverna</h1>
                <p>Emitido em: 15/11/2023 14:30:45</p>
            </div>
            
            <div class="content">
                <div class="info-geral">
                    <h2>Resumo do Estoque</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Total de Produtos</div>
                            <div class="info-value">42</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Total de Itens em Estoque</div>
                            <div class="info-value">1,248</div>
                        </div>
                        <div class="info-item valor-total">
                            <div class="info-label">Valor Total do Estoque</div>
                            <div class="info-value">R$ 28.450,75</div>
                        </div>
                    </div>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Produto</th>
                            <th>Categoria</th>
                            <th class="text-right">Preço Unit.</th>
                            <th class="text-center">Quantidade</th>
                            <th class="text-right">Valor Total</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1001</td>
                            <td>Vinho Tinto Reserva</td>
                            <td>Vinhos</td>
                            <td class="text-right">R$ 45,90</td>
                            <td class="text-center">24</td>
                            <td class="text-right">R$ 1.101,60</td>
                            <td class="text-center"><span class="status-normal">NORMAL</span></td>
                        </tr>
                        <tr class="baixo-estoque">
                            <td>1002</td>
                            <td>Vinho Branco Seco</td>
                            <td>Vinhos</td>
                            <td class="text-right">R$ 38,50</td>
                            <td class="text-center">3</td>
                            <td class="text-right">R$ 115,50</td>
                            <td class="text-center"><span class="status-baixo">ESTOQUE BAIXO</span></td>
                        </tr>
                        <tr>
                            <td>1003</td>
                            <td>Espumante Brut</td>
                            <td>Espumantes</td>
                            <td class="text-right">R$ 67,80</td>
                            <td class="text-center">18</td>
                            <td class="text-right">R$ 1.220,40</td>
                            <td class="text-center"><span class="status-normal">NORMAL</span></td>
                        </tr>
                        <tr class="sem-estoque">
                            <td>1004</td>
                            <td>Whisky 12 anos</td>
                            <td>Destilados</td>
                            <td class="text-right">R$ 189,90</td>
                            <td class="text-center">0</td>
                            <td class="text-right">R$ 0,00</td>
                            <td class="text-center"><span class="status-sem">SEM ESTOQUE</span></td>
                        </tr>
                        <tr>
                            <td>1005</td>
                            <td>Cerveja Artesanal IPA</td>
                            <td>Cervejas</td>
                            <td class="text-right">R$ 12,90</td>
                            <td class="text-center">56</td>
                            <td class="text-right">R$ 722,40</td>
                            <td class="text-center"><span class="status-normal">NORMAL</span></td>
                        </tr>
                        <tr class="baixo-estoque">
                            <td>1006</td>
                            <td>Vodka Premium</td>
                            <td>Destilados</td>
                            <td class="text-right">R$ 42,50</td>
                            <td class="text-center">2</td>
                            <td class="text-right">R$ 85,00</td>
                            <td class="text-center"><span class="status-baixo">ESTOQUE BAIXO</span></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-right"><strong>Total Geral:</strong></td>
                            <td class="text-right"><strong>R$ 28.450,75</strong></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
                
                <div class="footer">
                    <div class="logo">
                        <div class="logo-icon">🍷</div>
                        <div>Sistema Taverna - Gestão de Adega</div>
                    </div>
                    <p>Página 1 de 1 | Relatório gerado automaticamente</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>