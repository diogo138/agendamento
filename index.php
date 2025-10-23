<?php get_header(); ?>
<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <form id="msform">
            <!-- progressbar -->
            <ul id="progressbar">
                <li class="active">Dados Pessoais</li>
                <li>Deslocamento</li>
                <li>Viatura</li>
            </ul>

            <!-- fieldsets -->
            <!-- ETAPA 1: Dados Pessoais -->
            <fieldset>
                <h2 class="fs-title">Dados Pessoais</h2>
                <h3 class="fs-subtitle">Informações do encarregado e motorista</h3>

                <h4 style="text-align: left; color: #1a5490; margin: 15px 0 10px 0; font-size: 14px;">Encarregado</h4>
                <div class="form-row">
                    <input type="text" name="encarregado_posto" placeholder="Posto/Graduação" required />
                    <input type="text" name="encarregado_re" placeholder="RE" required />
                </div>
                <input type="text" name="encarregado_nome" placeholder="Nome de Guerra" required />

                <h4 style="text-align: left; color: #1a5490; margin: 15px 0 10px 0; font-size: 14px;">Motorista *</h4>
                <div class="form-row">
                    <input type="text" name="motorista_posto" placeholder="Posto/Graduação *" required />
                    <input type="text" name="motorista_re" placeholder="RE *" required />
                </div>
                <input type="text" name="motorista_nome" placeholder="Nome de Guerra *" required />

                <h4 style="text-align: left; color: #1a5490; margin: 15px 0 10px 0; font-size: 14px;">Auxiliares</h4>
                <select name="tem_auxiliares" id="tem_auxiliares">
                    <option value="nao">Não haverá auxiliares</option>
                    <option value="sim">Sim, haverá auxiliares</option>
                </select>

                <div id="auxiliares-container" style="display: none;">
                    <div class="auxiliares-list">
                        <!-- Auxiliar 1 -->
                        <div class="auxiliar-item" data-auxiliar="1">
                            <h5 style="text-align: left; color: #666; margin: 10px 0 5px 0; font-size: 13px;">Auxiliar 1
                            </h5>
                            <div class="form-row">
                                <input type="text" name="auxiliar_1_posto" placeholder="Posto/Graduação" />
                                <input type="text" name="auxiliar_1_re" placeholder="RE" />
                            </div>
                            <input type="text" name="auxiliar_1_nome" placeholder="Nome de Guerra" />
                        </div>
                    </div>

                    <button type="button" id="add-auxiliar" class="action-button-previous"
                        style="width: auto; padding: 10px 20px; margin-top: 10px;">
                        + Adicionar Auxiliar
                    </button>
                    <p id="auxiliar-limit-msg" style="font-size: 11px; color: #666; margin-top: 5px;">
                        Você pode adicionar até 3 auxiliares
                    </p>
                </div>

                <h4 style="text-align: left; color: #1a5490; margin: 15px 0 10px 0; font-size: 14px;">Contato</h4>
                <input type="email" name="email" placeholder="E-mail *" required />
                <input type="tel" name="contato" placeholder="Contato (Telefone) *" required />

                <input type="button" name="next" class="next action-button" value="Próximo" />
            </fieldset>

            <!-- ETAPA 2: Informações do Deslocamento -->
            <fieldset>
                <h2 class="fs-title">Informações do Deslocamento</h2>
                <h3 class="fs-subtitle">Dados sobre a viagem</h3>

                <div class="form-row">
                    <input type="date" name="data_deslocamento" placeholder="Data do Deslocamento *" required />
                    <input type="time" name="horario_deslocamento" placeholder="Horário *" required />
                </div>

                <input type="text" name="destino" placeholder="Destino *" required />
                <input type="text" name="endereco" placeholder="Endereço" />
                <textarea name="motivo_deslocamento" placeholder="Motivo do Deslocamento" rows="4"></textarea>

                <input type="button" name="previous" class="previous action-button-previous" value="Anterior" />
                <input type="button" name="next" class="next action-button" value="Próximo" />
            </fieldset>

            <!-- ETAPA 3: Informações da Viatura -->
            <fieldset>
                <h2 class="fs-title">Informações da Viatura</h2>
                <h3 class="fs-subtitle">Dados do veículo e autorização</h3>

                <select name="viatura_propria" id="viatura_propria" required>
                    <option value="">O Deslocamento será realizado com viatura da própria unidade? *</option>
                    <option value="sim">Sim</option>
                    <option value="nao">Não</option>
                </select>

                <div id="dados-viatura-container" style="display: none;">
                    <input type="text" name="marca_modelo" placeholder="Marca/Modelo/Ano" />
                    <input type="text" name="prefixo_viatura" placeholder="Prefixo da Viatura" />
                </div>

                <h4 style="text-align: left; color: #1a5490; margin: 15px 0 10px 0; font-size: 14px;">Autorização</h4>
                <select name="autorizado_por" required>
                    <option value="">Deslocamento autorizado por: *</option>
                    <option value="comandante">Comandante</option>
                    <option value="subcomandante">Subcomandante</option>
                    <option value="oficial_dia">Oficial de Dia</option>
                    <option value="outro">Outro</option>
                </select>

                <input type="text" name="posto_nome_oficial" placeholder="Posto/Nome do Oficial" />

                <div class="checkbox-container">
                    <input type="checkbox" id="confirmacao" name="confirmacao" required />
                    <label for="confirmacao">Confirmo todas as informações acima *</label>
                </div>

                <input type="button" name="previous" class="previous action-button-previous" value="Anterior" />
                <input type="submit" name="submit" class="submit action-button" value="Enviar" />
            </fieldset>
        </form>
    </div>
</div>
<?php get_footer(); ?>