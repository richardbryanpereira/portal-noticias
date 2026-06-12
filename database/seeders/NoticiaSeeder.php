<?php

namespace Database\Seeders;

use Illuminate\Container\Attributes\DB as AttributesDB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NoticiaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("noticias")->insert([
            [
                'titulo'=> 'tartup brasileira lança IA para automatizar atendimento ao cliente',
                'resumo'=> 'Nova plataforma utiliza inteligência artificial generativa para responder usuários em tempo real.',
                'conteudo'=> 'Uma startup brasileira anunciou o lançamento de uma solução baseada em inteligência artificial capaz de automatizar até 85% dos atendimentos ao cliente. A plataforma utiliza modelos de linguagem avançados para interpretar perguntas, gerar respostas contextualizadas e encaminhar casos complexos para atendentes humanos. A empresa afirma que a tecnologia pode reduzir custos operacionais e melhorar a satisfação dos consumidores.',
                'imagem'=> 'ia-atendimento.jpg',
                'categoria_id'=> '1',
                'usuario_id'=> '1',
                'ativo'=> '1',
                'created_at'=> now(),
                'updated_at'=>now(),
            ],


            [
                'titulo'=> 'Fabricante apresenta notebook com bateria de 48 horas',
                'resumo'=> 'Novo dispositivo promete autonomia recorde para usuários corporativos e estudantes.',
                'conteudo'=> 'Durante um evento de tecnologia, uma fabricante revelou um notebook equipado com processadores de baixo consumo energético e uma bateria de alta capacidade. Segundo a empresa, o equipamento pode permanecer ligado por até 48 horas em uso moderado. O produto também conta com tela OLED, conectividade 5G e recursos avançados de segurança.',
                'imagem'=> 'notebook-48h.jpg',
                'categoria_id'=> '2',
                'usuario_id'=> '1',
                'ativo'=> '1',
                'created_at'=> now(),
               'updated_at'=> now(),
            ],


            [
                'titulo'=> 'Plataforma de computação em nuvem anuncia expansão na América Latina',
                'resumo'=> 'Investimento inclui novos data centers e melhorias de infraestrutura.',
                'conteudo'=> 'Uma grande provedora de serviços em nuvem anunciou investimentos significativos na América Latina. O plano prevê a construção de novos data centers, aumento da capacidade de processamento e ampliação dos serviços oferecidos para empresas da região. Especialistas acreditam que a iniciativa ajudará a acelerar a transformação digital de diversos setores econômicos.',
                'imagem'=> 'cloud-latam.jpg',
                'categoria_id'=> '3',
                'usuario_id'=> '1',
                'ativo'=> '1',
                'created_at'=> now(),
               'updated_at'=>now(),
            ],

            [
                'titulo'=> 'Aplicativo de segurança digital detecta ameaças em tempo real',
                'resumo'=> 'Ferramenta utiliza aprendizado de máquina para identificar atividades suspeitas.',
                'conteudo'=> 'Uma empresa de cibersegurança lançou um aplicativo capaz de monitorar dispositivos continuamente e detectar possíveis ameaças em tempo real. O sistema analisa padrões de comportamento utilizando algoritmos de aprendizado de máquina e emite alertas automáticos quando identifica riscos potenciais. A solução é voltada tanto para usuários domésticos quanto corporativos.',
                'imagem'=> 'ciberseguranca-app.jpg',
                'categoria_id'=> '4',
                'usuario_id'=> '1',
                'ativo'=> '1',
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            
            [
                'titulo'=> 'Empresa desenvolve óculos inteligentes para tradução simultânea',
                'resumo'=> 'Dispositivo exibe traduções em tempo real diretamente nas lentes.',
                'conteudo'=> 'Uma empresa de tecnologia apresentou um protótipo de óculos inteligentes capazes de traduzir conversas em diferentes idiomas instantaneamente. O dispositivo utiliza reconhecimento de voz, processamento em nuvem e realidade aumentada para exibir as traduções diretamente nas lentes. A expectativa é que o produto chegue ao mercado nos próximos anos.',
                'imagem'=> 'oculos-traducao.jpg',
                'categoria_id'=> '5',
                'usuario_id'=> '1',
                'ativo'=> '1',
                'created_at'=> now(),
                'updated_at'=> now(),
            ]

        ]);
    }
}
