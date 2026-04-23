<?php
 
 
while ($opcao!=6){
 
echo "\nMenu inicial - Política de Segurança da Informação (PSI): \n";
echo "\n1- Quais são as consequências do descumprimento da PSI?\n";
echo "2- De quem é a responsabilidade pela PSI?\n";
echo "3- Explique melhor o que é a Política de Segurança da Informação (PSI)\n";
echo "4- Escopo da política\n";
echo "5- O que eu devo fazer para respeitar a PSI?\n";
echo "6- Sair\n";
 
 
$opcao=readline("Digite o número de qual das opções acima você deseja saber mais: \n");
 
 
 
switch ($opcao){
    case 1:
        echo "Uma das principais consequências do não cumprimento da PSI é o risco de sanções administrativas conforme a legislação vigente.";
        break;
    case 2:
        echo "A responsabilidade é de todos. A PSI deverá ser observada por todos os usuários de informação, então como novo funcionário, tome cuidado para não infringi-la! Caso tenha dúvidas de como fazer isso, volte no Menu Inicial e digite 4 ou 5.";
        break;
    case 3:
        echo "Esta Política de Segurança da Informação tem como objetivo estabelecer os princípios, diretrizes, responsabilidades e práticas para a proteção das informações do(a) Órgão/Entidade. A Política visa garantir a confidencialidade, integridade e disponibilidade das informações, assegurando o seu uso adequado e a mitigação de riscos à segurança da informação, bem como o cumprimento da Lei Geral de Proteção de Dados Pessoais (LGPD) e de outras normas vigentes.";
    case 4:
        echo "A PSI tem como finalidade estabelecer princípios e diretrizes para a implementação de ações e controles que garantam a segurança das informações e de dados pessoais, e no que couber, no relacionamento com outras entidades públicas ou privadas. ";
        break;
    case 5:
        echo "Para respeitar a Política de Segurança da Informação (PSI), você deve sempre ter cuidado com os dados pessoais dos usuários.\n
        - Nunca divulgue informações de nenhum usuário para terceiros. \n
        - É vedada a exploração de eventuais vulnerabilidades, as quais devem ser comunicadas às instâncias superiores assim que identificadas\n
        - É proibido o uso e a instalação de recursos de tecnologia da informação que não tenham sido adquiridos pela empresa.";
        break;
    case 6:
        break;
        default;
    echo "opção inválida.";
        break;
 
}
}
 
 
 
 
 
 
 
 
  ?>