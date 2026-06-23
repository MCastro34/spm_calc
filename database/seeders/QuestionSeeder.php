<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public $questions = [
        // Participação Social
        "Brinca voluntariamente com os pares numa variedade de jogos e actividades",
        "Espera pela sua vez",
        "Participa apropriadamente no tempo do círculo",
        "Transita suavemente para novas actividades",
        "Entra para as brincadeiras dos pares sem interromper a continuidade da actividade",
        "Segue as regras e as rotinas da sala",
        "Partilha os brinquedos e os materiais da sala quando lhe é pedido",
        "Trabalha cooperativamente com os pares para atingir um objectivo comum (ex: durante a limpeza, construções)",
        "Interage com os pares durante o jogo simbólico",
        "Resolve os conflitos dos pares sem a intervenção da Educadora",
        // Visão
        "Pisca os olhos, tapa os olhos ou queixa-se da luz da sala ou da luz do sol",
        "Distrai-se com objetos próximos ou pessoas (imagens, figuras nas paredes, janelas, outras crianças, etc)",
        "Tem dificuldade em localizar objectos ou pessoas ao olhar ao redor da sala ou do espaço de brincadeira",
        "Tem dificuldade em encontrar um objeto pretendido entre vários espalhados na secretária ou na mesa",
        "Olha para a sala ou para os pares enquanto a professora está a falar",
        "Tem dificuldade em identificar objetos pela cor ou pela forma",
        "Vai de encontro aos outros que estão a brincar no espaço de jogo",
        "Fixa intensamente pessoas ou objetos",
        "Gosta de observar objectos a rodar mais do que a maioria das crianças da sua idade",
        "Gosta de observar objectos a mover pelo canto do olho",
        // Audição
        "Mostra stresse perante altos sons (blocos que caem, gritos ou choro de outras crianças, corredores barulhentos, autoclismo, etc)",
        "Mostra stresse quando os colegas cantam ou usam instrumentos musicais",
        "Parece ignorar novas vozes ou novos sons na sala",
        "É incapaz de determinar a localização de sons ou vozes",
        "Faz barulhos, grunhidos, canta ou grita durante momentos de aula silenciosos",
        "Gosta de provocar certos sons repetidamente (ex: puxar várias vezes o autoclismo)",
        "Parece não ter consciência de sons que são notados pelos outros",
        "Tem dificuldade em estar atento quando a sala de aula é barulhenta",
        "Parece incapaz de seguir direções verbais",
        "Aborrece-se com ou comenta barulhos de fundo constantes que outras crianças ignoram (ex: ventoinha, tic-tac do relógio)",
        // Toque
        "Evita ser tocado pelos outros (ex: recusa ser tocado ou abraçado, recusa participar na roda de mãos dadas)",
        "Mostra stresse quando as mãos ou a cara estão sujas (ex: cola, tintas nos dedos, comida, etc)",
        "Mostra stresse quando lava as mãos quer em água quente quer em água fria",
        "Fica stressado com o toque acidental dos colegas (sacode onde foi tocado ou afasta-se dos colegas)",
        "Não limpa a saliva ou restos de comida na cara",
        "Fica stressado ao tocar em certas texturas (materiais da sala, utensílios, equipamentos desportivos, etc)",
        "Recusa vestir outras roupas por cima (ex: batas, kispos)",
        "Tem alta tolerância à dor (ex: mostra uma ligeira impressão ou nem repara nos cortes e nódoas negras que tem e que as demais crianças sentem dor)",
        "Parece não ter consciência da necessidade de usar a sanita (quer tenha xixi ou cócó)",
        "Evita tocar ou brincar com digitintas, plasticinas, pastas de modelar, areias, colas ou outros materiais",
        // Gosto e Olfacto
        "Lambe ou morde objectos (equipamentos do espaço onde brinca, mobílias, brinquedos, etc)",
        "Parece indiferente perante odores fortes ou pouco vulgares (ex: cola, tinta, marcadores, etc)",
        "Fica stressado perante os cheiros da sopa, perfume, laca do cabelo ou loções do corpo",
        "Fica stressado com o sabor da comida comparativamente às outras crianças da mesma idade",
        "Recusa experimentar novas comidas",
        // Consciência Corporal
        "Move a cadeira bruscamente (empurra a cadeira para baixo da mesa bruscamente ou afasta-a com muita força)",
        "Carrega no papel com muita força e parte com facilidade pontas dos lápis, crayons e batons de cola",
        "Salta constantemente: procura saltar para o chão de locais altos",
        "Fecha ou abre as portas com excessiva força",
        "Usa demasiada força quando brinca com os objectos (ex: dá pancadas nos instrumentos musicais ou esbarra blocos de construção uns contra os outros)",
        "Vai de encontro aos colegas com frequência (ex: enquanto está na fila ou enquanto se move no espaço onde brinca)",
        "Mastiga ou morde roupa, lápis, crayons, ou outros materiais da sala",
        "Transporta comida ou conteúdos de bebida bruscamente (pode amassar, partir ou deixar cair o conteúdo que transporta)",
        "Derruba as construções que as outras crianças fizeram (ex: torres de blocos, esculturas, estradas, carruagens)",
        "Quando está a recortar, fecha a tesoura com demasiada força",
        // Movimento e Equilíbrio
        "Rodopia ou gira à volta excessivamente",
        "Encosta-se às paredes, móveis ou pessoas como forma de apoio enquanto está de pé",
        "Escorrega, deita-se sobre a secretária/mesa ou segura a cabeça com as mãos enquanto está sentado à mesa de trabalho",
        "Tem um medo excessivo de actividades movimentadas, tais como andar de baloiço, cavalos de balancé, escorregas ou outros equipamentos de parque infantil",
        "Prefere actividades movimentadas",
        "Fica desorientado ou mostra receio quando se baixa para apanhar objectos do chão",
        "Tem dificuldade em recompor-se quando falha numa actividade",
        "Fica stressado quando está em equipamentos altos",
        "Tem uma coordenação pobre",
        "Tem dificuldade em acompanhar ritmos (ex: bater palmas ou pés segundo o ritmo)",
        // Planeamento Motor e Ideação
        "Fica 'preso' numa actividade à exclusão de outras",
        "Tem dificuldade em introduzir novas ideias durante as actividades",
        "Brinca de forma repetida durante o jogo livre; não modifica a actividade de forma a aumentar o desafio",
        "Necessita de adereços reais para se envolver no jogo funcional (ex: brincar com telefone)",
        "Tem dificuldade em imitar correctamente o que foi demonstrado previamente (ex: jogos com movimento, canções com gestos)",
        "Brinca com os seus próprios jogos, evita imitar os outros",
        "Tem dificuldade em copiar as construções com blocos do adulto ou de outra criança",
        "Tem dificuldade em usar coordenadamente as duas mãos para cortar, desenhar e pintar (i.e. uma mão segura no papel enquanto a outra trabalha)",
        "Não consegue completar tarefas com múltiplos passos",
        "Falha no desempenho sequencial das actividades da vida diária (ex: guardar os materiais na mochila, deitar os restos de comida no lixo, vestir o casaco antes de se ir embora)"
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Participação Social
        for ($i = 0; $i < 10; $i++) {
            Question::factory()->create([
                'question' => $this->questions[$i],
                'invert' => true,
                'category_id' => 1,
            ]);
        }

        // Visão
        for ($i = 10; $i < 20; $i++) {
            Question::factory()->create([
                'question' => $this->questions[$i],
                'category_id' => 2,
            ]);
        }

        // Audição
        for ($i = 20; $i < 30; $i++) {
            Question::factory()->create([
                'question' => $this->questions[$i],
                'category_id' => 3,
            ]);
        }

        // Toque
        for ($i = 30; $i < 40; $i++) {
            Question::factory()->create([
                'question' => $this->questions[$i],
                'category_id' => 4,
            ]);
        }

        // Gosto e Olfacto
        for ($i = 40; $i < 45; $i++) {
            Question::factory()->create([
                'question' => $this->questions[$i],
                'category_id' => 5,
            ]);
        }

        // Consciência Corporal
        for ($i = 45; $i < 55; $i++) {
            Question::factory()->create([
                'question' => $this->questions[$i],
                'category_id' => 6,
            ]);
        }

        // Movimento e Equilíbrio
        for ($i = 55; $i < 65; $i++) {
            Question::factory()->create([
                'question' => $this->questions[$i],
                'category_id' => 7,
            ]);
        }

        // Planeamento Motor e Ideação
        for ($i = 65; $i < 75; $i++) {
            Question::factory()->create([
                'question' => $this->questions[$i],
                'category_id' => 8,
            ]);
        }
    }
}
