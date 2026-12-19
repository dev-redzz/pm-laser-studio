CREATE DATABASE IF NOT EXISTS pmlaser CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pmlaser;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS login_tentativas, produto_fotos, produtos, galeria, categorias, solicitacoes, configuracoes, usuarios;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  usuario VARCHAR(60) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL,
  ultimo_acesso DATETIME NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE configuracoes (
  chave VARCHAR(60) PRIMARY KEY,
  valor TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE categorias (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  descricao VARCHAR(255) NULL,
  imagem VARCHAR(255) NULL,
  ordem INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE produtos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT UNSIGNED NULL,
  nome VARCHAR(150) NOT NULL,
  slug VARCHAR(170) NOT NULL UNIQUE,
  descricao TEXT NULL,
  personalizacao TEXT NULL,
  materiais VARCHAR(255) NULL,
  imagem VARCHAR(255) NULL,
  destaque TINYINT(1) NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  ordem INT NOT NULL DEFAULT 0,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_prod_cat FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE produto_fotos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  produto_id INT UNSIGNED NOT NULL,
  imagem VARCHAR(255) NOT NULL,
  ordem INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_foto_prod FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE galeria (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT UNSIGNED NULL,
  titulo VARCHAR(150) NOT NULL,
  descricao VARCHAR(255) NULL,
  imagem VARCHAR(255) NOT NULL,
  ordem INT NOT NULL DEFAULT 0,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_gal_cat FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE solicitacoes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  whatsapp VARCHAR(30) NOT NULL,
  email VARCHAR(150) NULL,
  produto_id INT UNSIGNED NULL,
  produto_nome VARCHAR(150) NULL,
  tipo VARCHAR(30) NOT NULL DEFAULT 'orcamento',
  quantidade VARCHAR(30) NULL,
  prazo VARCHAR(60) NULL,
  mensagem TEXT NULL,
  arquivo VARCHAR(255) NULL,
  status ENUM('nova','em_andamento','concluida','cancelada') NOT NULL DEFAULT 'nova',
  observacao TEXT NULL,
  ip VARCHAR(45) NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (status),
  INDEX (criado_em)
) ENGINE=InnoDB;

CREATE TABLE login_tentativas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip VARCHAR(45) NOT NULL,
  momento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (ip, momento)
) ENGINE=InnoDB;

INSERT INTO usuarios (nome, usuario, senha_hash) VALUES
('Administrador', 'admin', '$2y$10$jPCC67qtsBzr.4b0T8R2JenhRO7LlVlqO/4Q5JUKxpMpoRtdP2cGe');

INSERT INTO configuracoes (chave, valor) VALUES
('empresa', 'PM Laser Studio'),
('slogan', 'Personalizados a Laser'),
('whatsapp', ''),
('telefone', ''),
('email', ''),
('instagram', 'pmlaserstudio_'),
('endereco', ''),
('cidade', 'Codó – MA'),
('horario', 'Segunda a sábado, das 8h às 18h'),
('atendimento_info', 'Atendimento pelo WhatsApp e Instagram. Enviamos para todo o Brasil — consulte.'),
('hero_titulo', 'Transformamos suas ideias em peças únicas.'),
('hero_destaque', 'peças únicas.'),
('hero_subtitulo', 'Gravação e personalização a laser para presentes, empresas e momentos especiais.'),
('hero_imagem', ''),
('dif1_titulo', 'Precisão no detalhe'),
('dif1_texto', 'Gravação a laser nítida e permanente, do traço mais fino ao logotipo completo.'),
('dif2_titulo', 'Personalização total'),
('dif2_texto', 'Nomes, datas, frases, logos ou a sua própria arte. Cada peça é feita para você.'),
('dif3_titulo', 'Diversos materiais'),
('dif3_texto', 'Inox, alumínio, madeira, MDF, couro sintético, acrílico e outros materiais compatíveis.'),
('dif4_titulo', 'Atendimento próximo'),
('dif4_texto', 'Você aprova a arte antes da gravação e acompanha tudo direto pelo WhatsApp.'),
('sobre_titulo', 'Um estúdio dedicado ao detalhe'),
('sobre_texto', 'A PM Laser Studio nasceu para transformar objetos do dia a dia em peças com significado. Trabalhamos com gravação e personalização a laser para presentes, datas especiais, eventos e empresas.\n\nCada projeto começa com uma conversa: entendemos a sua ideia, preparamos a arte e só gravamos depois da sua aprovação.'),
('cta_titulo', 'Tem uma ideia? A gente grava.'),
('cta_texto', 'Envie sua arte, uma foto de referência ou apenas descreva o que imaginou. Nós ajudamos a transformar em uma peça única.'),
('footer_texto', 'Gravação e personalização a laser em copos, garrafas, chaveiros, placas, presentes e produtos corporativos.'),
('meta_descricao', 'PM Laser Studio — gravação e personalização a laser em copos, garrafas, chaveiros, placas, presentes e brindes corporativos. Solicite seu orçamento pelo WhatsApp.'),
('msg_orcamento', 'Olá, PM Laser Studio! Gostaria de solicitar um orçamento.'),
('msg_produto', 'Olá, PM Laser Studio! Quero um orçamento de *{produto}*.'),
('msg_personalizar', 'Olá! Quero personalizar o produto *{produto}*. Posso enviar minha arte ou ideia por aqui?'),
('msg_ideia', 'Olá, PM Laser Studio! Tenho uma ideia para realizar e gostaria de conversar sobre a personalização.'),
('msg_atendente', 'Olá! Gostaria de falar com um atendente da PM Laser Studio.');

INSERT INTO categorias (id, nome, slug, descricao, ordem) VALUES
(1, 'Copos personalizados', 'copos', 'Copos térmicos, long drinks e canecas com gravação permanente.', 1),
(2, 'Garrafas e squeezes', 'garrafas', 'Garrafas térmicas e squeezes gravados com nome, frase ou logo.', 2),
(3, 'Chaveiros personalizados', 'chaveiros', 'Chaveiros em madeira, metal e acrílico para presentes e brindes.', 3),
(4, 'Placas e identificações', 'placas', 'Placas de porta, patrimônio, homenagem e sinalização.', 4),
(5, 'Presentes personalizados', 'presentes', 'Peças únicas para aniversários, casamentos e datas especiais.', 5),
(6, 'Produtos corporativos', 'corporativos', 'Brindes e kits com a identidade da sua empresa.', 6),
(7, 'Madeira, metal e outros', 'madeira-metal', 'Gravação em madeira, metal e outros materiais compatíveis.', 7);

INSERT INTO produtos (categoria_id, nome, slug, descricao, personalizacao, materiais, destaque, ordem) VALUES
(1, 'Copo térmico personalizado', 'copo-termico-personalizado', 'Copo térmico com gravação a laser que não desbota nem descasca. Ideal para presentes, equipes e eventos.', 'Nome, frase, data, logotipo ou arte própria. Gravação em uma ou mais faces.', 'Aço inox', 1, 1),
(1, 'Copo long drink gravado', 'copo-long-drink-gravado', 'Copos para festas, casamentos e aniversários com a marca do evento ou o nome dos convidados.', 'Nome dos convidados, data, monograma ou logo do evento.', 'Acrílico, alumínio', 0, 2),
(2, 'Garrafa térmica personalizada', 'garrafa-termica-personalizada', 'Garrafa térmica com acabamento premium e gravação precisa. Um presente útil que acompanha o dia a dia.', 'Nome, frase, ícone ou logotipo da empresa.', 'Aço inox', 1, 1),
(2, 'Squeeze personalizado', 'squeeze-personalizado', 'Squeeze para academias, equipes esportivas, eventos e ações promocionais.', 'Nome, número, logo da equipe ou da empresa.', 'Alumínio, inox', 0, 2),
(3, 'Chaveiro em madeira', 'chaveiro-em-madeira', 'Chaveiro com gravação a laser em madeira, leve e com acabamento natural.', 'Nome, iniciais, data, desenho ou formato especial.', 'Madeira, MDF', 1, 1),
(3, 'Chaveiro metálico gravado', 'chaveiro-metalico-gravado', 'Chaveiro em metal com gravação fina e durável, perfeito para brindes e lembranças.', 'Nome, frase curta, logo ou QR Code.', 'Metal, inox', 0, 2),
(4, 'Placa de identificação', 'placa-de-identificacao', 'Placas para portas, salas, equipamentos e patrimônio, com leitura clara e acabamento profissional.', 'Texto, numeração, logotipo e formato sob medida.', 'Aço escovado, acrílico, MDF', 1, 1),
(4, 'Placa de homenagem', 'placa-de-homenagem', 'Placas para homenagens, formaturas, inaugurações e reconhecimento.', 'Texto da homenagem, brasão, logo e data.', 'Metal, madeira, acrílico', 0, 2),
(5, 'Tábua de corte personalizada', 'tabua-de-corte-personalizada', 'Tábua com gravação a laser, um presente marcante para casais, famílias e amantes da cozinha.', 'Nomes, sobrenome da família, data, receita ou desenho.', 'Madeira', 1, 1),
(5, 'Caixa presente gravada', 'caixa-presente-gravada', 'Caixa em madeira ou MDF para presentes, padrinhos, maternidade e datas especiais.', 'Nome, mensagem, data e arte personalizada na tampa.', 'MDF, madeira', 0, 2),
(6, 'Canetas com logotipo', 'canetas-com-logotipo', 'Canetas gravadas com a marca da sua empresa para brindes, eventos e equipes.', 'Logotipo, nome do colaborador ou slogan.', 'Metal, alumínio', 1, 1),
(6, 'Kit corporativo', 'kit-corporativo', 'Kits montados sob medida com a identidade da sua empresa: copo, garrafa, caneta, chaveiro e mais.', 'Logotipo e nome de cada colaborador ou cliente.', 'Diversos', 1, 2),
(7, 'Quadro em madeira gravada', 'quadro-em-madeira-gravada', 'Quadros decorativos com gravação de fotos, mapas, frases ou ilustrações.', 'Foto, frase, mapa de um lugar especial ou arte própria.', 'Madeira, MDF', 1, 1),
(7, 'Gravação em peça do cliente', 'gravacao-em-peca-do-cliente', 'Tem uma peça e quer gravar nela? Avaliamos o material e fazemos a gravação, se for compatível.', 'Texto, logo, arte ou numeração — conforme o material.', 'Metal, madeira, couro sintético, acrílico e outros', 0, 2);
