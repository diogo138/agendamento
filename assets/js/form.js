//jQuery time
var current_fs, next_fs, previous_fs;
var left, opacity, scale;
var animating;
var auxiliarCount = 1; // Começa com 1 auxiliar
var maxAuxiliares = 3;

// Controle de exibição dos auxiliares
$("#tem_auxiliares").change(function () {
  if ($(this).val() === "sim") {
    $("#auxiliares-container").slideDown(400);
  } else {
    $("#auxiliares-container").slideUp(400);
    // Limpar campos dos auxiliares
    $(".auxiliar-item input").val("");
  }
});

// Controle de exibição dos dados da viatura
$("#viatura_propria").change(function () {
  if ($(this).val() === "sim") {
    $("#dados-viatura-container").slideDown(400);
  } else {
    $("#dados-viatura-container").slideUp(400);
    // Limpar campos da viatura
    $("#dados-viatura-container input").val("");
  }
});

// Adicionar novo auxiliar
$("#add-auxiliar").click(function () {
  if (auxiliarCount < maxAuxiliares) {
    auxiliarCount++;

    var novoAuxiliar = `
            <div class="auxiliar-item" data-auxiliar="${auxiliarCount}">
                <button type="button" class="remove-auxiliar" onclick="removerAuxiliar(this)">×</button>
                <h5 style="text-align: left; color: #666; margin: 10px 0 5px 0; font-size: 13px;">Auxiliar ${auxiliarCount}</h5>
                <div class="form-row">
                    <input type="text" name="auxiliar_${auxiliarCount}_posto" placeholder="Posto/Graduação"/>
                    <input type="text" name="auxiliar_${auxiliarCount}_re" placeholder="RE"/>
                </div>
                <input type="text" name="auxiliar_${auxiliarCount}_nome" placeholder="Nome de Guerra"/>
            </div>
        `;

    $(".auxiliares-list").append(novoAuxiliar);

    // Se atingiu o limite, esconder botão
    if (auxiliarCount >= maxAuxiliares) {
      $("#add-auxiliar").hide();
      $("#auxiliar-limit-msg").html(
        '<span style="color: #dc3545;">Limite máximo de auxiliares atingido (3/3)</span>'
      );
    } else {
      $("#auxiliar-limit-msg").html(
        `Você pode adicionar mais ${maxAuxiliares - auxiliarCount} auxiliar(es)`
      );
    }
  }
});

// Remover auxiliar
function removerAuxiliar(btn) {
  $(btn)
    .closest(".auxiliar-item")
    .fadeOut(300, function () {
      $(this).remove();
      auxiliarCount--;

      // Renumerar auxiliares restantes
      $(".auxiliar-item").each(function (index) {
        var novoNum = index + 1;
        $(this).attr("data-auxiliar", novoNum);
        $(this)
          .find("h5")
          .text("Auxiliar " + novoNum);
        $(this)
          .find("input")
          .each(function () {
            var name = $(this).attr("name");
            var newName = name.replace(/auxiliar_\d+/, "auxiliar_" + novoNum);
            $(this).attr("name", newName);
          });
      });

      // Mostrar botão adicionar novamente
      $("#add-auxiliar").show();
      $("#auxiliar-limit-msg").html(
        `Você pode adicionar mais ${maxAuxiliares - auxiliarCount} auxiliar(es)`
      );
    });
}

$(".next").click(function () {
  if (animating) return false;
  animating = true;

  current_fs = $(this).parent();
  next_fs = $(this).parent().next();

  //activate next step on progressbar using the index of next_fs
  $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

  //show the next fieldset
  next_fs.show();
  //hide the current fieldset with style
  current_fs.animate(
    { opacity: 0 },
    {
      step: function (now, mx) {
        //as the opacity of current_fs reduces to 0 - stored in "now"
        //1. scale current_fs down to 80%
        scale = 1 - (1 - now) * 0.2;
        //2. bring next_fs from the right(50%)
        left = now * 50 + "%";
        //3. increase opacity of next_fs to 1 as it moves in
        opacity = 1 - now;
        current_fs.css({
          transform: "scale(" + scale + ")",
          position: "absolute",
        });
        next_fs.css({ left: left, opacity: opacity });
      },
      duration: 800,
      complete: function () {
        current_fs.hide();
        animating = false;
      },
      //this comes from the custom easing plugin
      easing: "easeInOutBack",
    }
  );
});

$(".previous").click(function () {
  if (animating) return false;
  animating = true;

  current_fs = $(this).parent();
  previous_fs = $(this).parent().prev();

  //de-activate current step on progressbar
  $("#progressbar li")
    .eq($("fieldset").index(current_fs))
    .removeClass("active");

  //show the previous fieldset
  previous_fs.show();
  //hide the current fieldset with style
  current_fs.animate(
    { opacity: 0 },
    {
      step: function (now, mx) {
        //as the opacity of current_fs reduces to 0 - stored in "now"
        //1. scale previous_fs from 80% to 100%
        scale = 0.8 + (1 - now) * 0.2;
        //2. take current_fs to the right(50%) - from 0%
        left = (1 - now) * 50 + "%";
        //3. increase opacity of previous_fs to 1 as it moves in
        opacity = 1 - now;
        current_fs.css({ left: left });
        previous_fs.css({
          transform: "scale(" + scale + ")",
          opacity: opacity,
        });
      },
      duration: 800,
      complete: function () {
        current_fs.hide();
        animating = false;
      },
      //this comes from the custom easing plugin
      easing: "easeInOutBack",
    }
  );
});

$(".submit").click(function (e) {
  e.preventDefault();

  // Aqui você pode adicionar a lógica para enviar o formulário
  // Por exemplo, via AJAX para o WordPress

  var formData = $("#msform").serialize();

  alert(
    "Agendamento realizado com sucesso!\n\nEm produção, os dados serão enviados para processamento."
  );
  console.log(formData);

  // Exemplo de envio AJAX (descomente para usar):
  /*
    $.ajax({
        url: ajax_object.ajax_url, // URL do WordPress AJAX
        type: 'POST',
        data: {
            action: 'agendar_viatura',
            formData: formData
        },
        success: function(response) {
            alert('Agendamento realizado com sucesso!');
            $("#msform")[0].reset();
            // Voltar para a primeira etapa
            $("fieldset").hide();
            $("fieldset:first").show();
            $("#progressbar li").removeClass("active");
            $("#progressbar li:first").addClass("active");
        },
        error: function() {
            alert('Erro ao realizar agendamento. Tente novamente.');
        }
    });
    */
});
