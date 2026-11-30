<?php

namespace App\Support;

use Illuminate\Support\Collection;

final class EditorialContent
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function all(): Collection
    {
        return collect(self::articles());
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        return self::all()->firstWhere('slug', $slug);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function articles(): array
    {
        return [
            [
                'slug' => 'como-escolher-tamanho-roupa-online',
                'title' => 'Como escolher o tamanho certo ao comprar roupa online',
                'excerpt' => 'Um passo a passo para comparar suas medidas com a peça e avaliar o caimento antes da compra.',
                'category' => 'Guia de compra',
                'reading_time' => '6 min',
                'updated_at' => '2026-11-30',
                'sections' => [
                    ['title' => 'Comece pelas medidas do corpo', 'paragraphs' => ['Use uma fita métrica sem apertar. Meça busto, cintura e quadril usando uma roupa leve. Mantenha a fita paralela ao chão e anote os números em centímetros.', 'Para calças, observe também a altura do gancho e o comprimento que você costuma usar. Em blusas e vestidos, a largura dos ombros ajuda a prever se a peça ficará confortável.']],
                    ['title' => 'Compare medidas, não apenas letras', 'paragraphs' => ['P, M e G podem variar entre modelagens. Dê prioridade à tabela de medidas da peça e escolha a medida que acomoda a parte mais larga do seu corpo.', 'Quando estiver entre dois tamanhos, considere o tecido e o efeito desejado: tecidos sem elasticidade geralmente pedem mais folga; uma proposta ampla pode permitir o tamanho menor sem comprometer o movimento.']],
                    ['title' => 'Observe tecido e proposta de caimento', 'paragraphs' => ['Leia se a peça é ajustada, reta, ampla ou oversized. Confira também se há elástico, forro, fechamento ou regulagem.', 'Se ainda houver dúvida, envie suas medidas ao atendimento antes de concluir o pedido. Uma comparação orientada reduz trocas e aumenta a chance de acertar o caimento.']],
                ],
            ],
            [
                'slug' => 'como-combinar-conjuntos-femininos',
                'title' => 'Como combinar conjuntos femininos em diferentes ocasiões',
                'excerpt' => 'Aprenda a aproveitar as peças juntas e separadas, mudando acessórios, calçados e sobreposições.',
                'category' => 'Como usar',
                'reading_time' => '5 min',
                'updated_at' => '2026-11-30',
                'sections' => [
                    ['title' => 'Use o conjunto como base', 'paragraphs' => ['Vestir as duas peças cria continuidade visual e facilita a produção. Para o trabalho, prefira acessórios estruturados e calçado de linhas simples. Em momentos informais, bolsas leves e sandálias deixam o resultado descontraído.']],
                    ['title' => 'Multiplique as combinações', 'paragraphs' => ['A parte de cima pode acompanhar jeans, saia ou uma calça de cor neutra. A parte de baixo funciona com camisa, regata ou tricô, conforme a estação.', 'Repita uma cor presente no conjunto em apenas um acessório para criar unidade sem deixar o visual excessivamente combinado.']],
                    ['title' => 'Equilibre volumes', 'paragraphs' => ['Se a calça é ampla, uma parte superior mais curta ou colocada por dentro ajuda a marcar a cintura. Se a blusa tem volume, combine-a com uma base de linhas mais limpas.', 'Essas sugestões são pontos de partida: conforto e preferência pessoal devem orientar a escolha final.']],
                ],
            ],
            [
                'slug' => 'guia-tecidos-linho-alfaiataria-sensorial',
                'title' => 'Linho, alfaiataria e tecido sensorial: entenda as diferenças',
                'excerpt' => 'Saiba quais informações observar na etiqueta para entender toque, estrutura e cuidados de cada peça.',
                'category' => 'Tecidos',
                'reading_time' => '7 min',
                'updated_at' => '2026-11-30',
                'sections' => [
                    ['title' => 'Linho e misturas com linho', 'paragraphs' => ['O termo linho pode indicar a fibra ou uma mistura de fibras. Por isso, confirme os percentuais na etiqueta: eles influenciam toque, amassamento, respirabilidade e manutenção.', 'A aparência levemente marcada faz parte de muitas peças com linho e não deve ser confundida automaticamente com defeito.']],
                    ['title' => 'Alfaiataria descreve construção', 'paragraphs' => ['Alfaiataria não é uma composição de tecido. O termo costuma indicar modelagem mais estruturada, recortes, pregas e acabamento preciso. A composição pode variar bastante entre peças.', 'Antes da compra, observe forro, fechamento, elasticidade e instruções de conservação.']],
                    ['title' => 'Nomes comerciais exigem conferência', 'paragraphs' => ['Expressões como “tecido sensorial” descrevem uma experiência de toque ou um nome comercial, mas não substituem a composição. A etiqueta interna é a referência para saber quais fibras formam a peça.', 'Na Malu Store, quando a composição exata não estiver cadastrada, recomendamos solicitar uma foto da etiqueta ao atendimento.']],
                ],
            ],
            [
                'slug' => 'como-lavar-e-conservar-roupas',
                'title' => 'Como lavar e conservar suas roupas por mais tempo',
                'excerpt' => 'Uma rotina simples de separação, lavagem, secagem e armazenamento para preservar as peças.',
                'category' => 'Cuidados',
                'reading_time' => '6 min',
                'updated_at' => '2026-11-30',
                'sections' => [
                    ['title' => 'A etiqueta vem primeiro', 'paragraphs' => ['Os símbolos da etiqueta indicam temperatura, tipo de lavagem, possibilidade de alvejante, secagem e passagem. Essas instruções prevalecem sobre recomendações genéricas.', 'Separe cores claras, escuras e intensas. Feche zíperes, esvazie bolsos e vire peças delicadas do avesso.']],
                    ['title' => 'Reduza atrito e calor', 'paragraphs' => ['Ciclos suaves, água fria quando permitida e sabão na quantidade correta costumam reduzir desgaste. Sacos protetores ajudam peças com alças, bordados ou tecidos finos.', 'Evite torcer. O calor excessivo pode alterar fibras, elásticos e dimensões, portanto siga a indicação de secagem da etiqueta.']],
                    ['title' => 'Guarde somente peças secas', 'paragraphs' => ['Cabides adequados evitam marcas em ombros; peças pesadas podem deformar quando penduradas e devem ser dobradas. Mantenha o armário ventilado e sem incidência direta de sol.', 'Antes de guardar por longos períodos, lave a peça e confirme que ela está completamente seca.']],
                ],
            ],
            [
                'slug' => 'looks-femininos-para-trabalho',
                'title' => 'Looks femininos para o trabalho: conforto e intenção',
                'excerpt' => 'Ideias para montar uma rotina de roupas versátil respeitando seu ambiente profissional e seu estilo.',
                'category' => 'Inspiração',
                'reading_time' => '5 min',
                'updated_at' => '2026-11-30',
                'sections' => [
                    ['title' => 'Entenda o ambiente', 'paragraphs' => ['O grau de formalidade varia entre profissões. Observe as regras do local e adapte comprimento, transparência e modelagem sem abrir mão do conforto.', 'Uma terceira peça, como blazer ou camisa aberta, permite ajustar rapidamente a produção.']],
                    ['title' => 'Crie uma base repetível', 'paragraphs' => ['Calça de bom caimento, camisa, conjunto coordenado e vestido de linhas simples formam uma base fácil de alternar. Cores que conversam entre si aumentam o número de combinações.', 'Escolha calçados nos quais você consiga permanecer durante toda a rotina, não apenas nos primeiros minutos.']],
                    ['title' => 'Teste antes de sair', 'paragraphs' => ['Sente, caminhe e levante os braços para conferir mobilidade. Verifique a peça sob diferentes luzes para identificar transparência e leve uma sobreposição se o ambiente tiver ar-condicionado intenso.']],
                ],
            ],
            [
                'slug' => 'como-usar-calca-pantalona',
                'title' => 'Como escolher e usar calça pantalona',
                'excerpt' => 'Proporção, comprimento, cintura e tecido: os pontos que mudam o caimento de uma pantalona.',
                'category' => 'Como usar',
                'reading_time' => '5 min',
                'updated_at' => '2026-11-30',
                'sections' => [
                    ['title' => 'Confira cintura e quadril', 'paragraphs' => ['A cintura deve permanecer no lugar sem apertar. No quadril, pregas e bolsos precisam assentar sem abrir ou repuxar.', 'Modelagens diferentes produzem resultados diferentes; não existe uma única pantalona adequada para todos os corpos.']],
                    ['title' => 'Ajuste o comprimento ao calçado', 'paragraphs' => ['Experimente com o calçado que pretende usar. A barra muito longa pode arrastar e se desgastar; curta demais altera a proporção planejada.', 'Se necessário, faça a barra somente depois da primeira lavagem, respeitando a etiqueta, pois algumas fibras podem sofrer alteração dimensional.']],
                    ['title' => 'Combine volumes conscientemente', 'paragraphs' => ['Uma blusa por dentro evidencia a cintura. Croppeds e coletes criam uma linha superior curta, enquanto camisas amplas formam uma proposta mais fluida.', 'O melhor equilíbrio é aquele que permite movimento e representa o seu estilo.']],
                ],
            ],
            [
                'slug' => 'guia-combinacao-de-cores',
                'title' => 'Guia prático de combinação de cores nas roupas',
                'excerpt' => 'Três estratégias simples para usar neutros, tons próximos e pontos de contraste.',
                'category' => 'Estilo',
                'reading_time' => '5 min',
                'updated_at' => '2026-11-30',
                'sections' => [
                    ['title' => 'Comece pelos neutros', 'paragraphs' => ['Preto, branco, marrom, bege e azul-marinho costumam funcionar como base. Acrescente uma cor em bolsa, calçado ou parte superior para testar combinações sem mudar todo o guarda-roupa.']],
                    ['title' => 'Explore tons próximos', 'paragraphs' => ['Cores vizinhas, como azul e verde ou rosa e vinho, criam transições suaves. Usar variações claras e escuras da mesma cor forma um conjunto tonal.']],
                    ['title' => 'Use contraste com intenção', 'paragraphs' => ['Cores opostas ou muito diferentes atraem atenção. Se quiser um resultado mais contido, concentre o contraste em uma única peça e repita tons neutros no restante.', 'A luz da tela pode alterar a percepção de cor; confira a descrição e, quando necessário, solicite imagens adicionais.']],
                ],
            ],
            [
                'slug' => 'como-avaliar-caimento-da-roupa',
                'title' => 'Como avaliar o caimento de uma roupa',
                'excerpt' => 'Sinais de ajuste, mobilidade e conforto para observar no provador ou em casa.',
                'category' => 'Guia de compra',
                'reading_time' => '6 min',
                'updated_at' => '2026-11-30',
                'sections' => [
                    ['title' => 'Procure linhas sem tensão', 'paragraphs' => ['Costuras laterais devem permanecer próximas da posição planejada. Rugas que partem de um ponto específico podem indicar tensão, enquanto excesso de tecido pode formar dobras onde a modelagem deveria assentar.']],
                    ['title' => 'Teste movimentos reais', 'paragraphs' => ['Caminhe, sente, agache levemente e movimente os braços. Uma peça bonita parada também precisa acompanhar as atividades para as quais será usada.', 'Observe se alças permanecem no lugar, se botões abrem e se a cintura enrola ou desce.']],
                    ['title' => 'Diferencie ajuste de proposta', 'paragraphs' => ['Uma peça ampla não está necessariamente grande, assim como uma peça ajustada não deve limitar a respiração. Consulte a descrição da modelagem e compare o resultado com a intenção do produto.']],
                ],
            ],
            [
                'slug' => 'guarda-roupa-versatil-entre-estacoes',
                'title' => 'Como adaptar o guarda-roupa entre as estações',
                'excerpt' => 'Sobreposições e escolhas práticas para dias que começam frios e terminam quentes.',
                'category' => 'Inspiração',
                'reading_time' => '5 min',
                'updated_at' => '2026-11-30',
                'sections' => [
                    ['title' => 'Trabalhe em camadas', 'paragraphs' => ['Uma base leve combinada a camisa, cardigan ou blazer permite retirar camadas ao longo do dia. Prefira peças que possam ser carregadas ou dobradas sem dificuldade.']],
                    ['title' => 'Observe o tecido, não só a manga', 'paragraphs' => ['Uma manga longa em material leve pode ser mais fresca que uma manga curta em tecido pesado. Composição, trama, forro e modelagem influenciam a sensação térmica.']],
                    ['title' => 'Planeje combinações repetíveis', 'paragraphs' => ['Escolha uma paleta pequena e peças que funcionem juntas. Assim, uma mesma calça pode acompanhar regata nos dias quentes e tricô leve quando a temperatura cair.']],
                ],
            ],
            [
                'slug' => 'comprar-moda-online-com-seguranca',
                'title' => 'Checklist para comprar moda online com segurança',
                'excerpt' => 'O que verificar em produto, pagamento, atendimento, entrega e troca antes de finalizar o pedido.',
                'category' => 'Guia de compra',
                'reading_time' => '6 min',
                'updated_at' => '2026-11-30',
                'sections' => [
                    ['title' => 'Leia a página inteira do produto', 'paragraphs' => ['Confira medidas, composição, cores, fotos, disponibilidade e prazo. Salve dúvidas e procure respostas antes do pagamento, especialmente sobre transparência, elasticidade e caimento.']],
                    ['title' => 'Verifique atendimento e políticas', 'paragraphs' => ['A loja deve apresentar canais de contato e explicar entrega, troca, privacidade e condições de pagamento. Leia essas páginas e guarde a confirmação do pedido.']],
                    ['title' => 'Proteja seus dados', 'paragraphs' => ['Confira se o endereço usa HTTPS e nunca envie senha ou código de autenticação pelo atendimento. Desconfie de solicitações de pagamento fora dos canais informados pela loja.', 'Ao receber, inspecione a peça antes de remover etiquetas e siga a política de troca caso encontre divergências.']],
                ],
            ],
        ];
    }
}
