var bible = {
	init: function(){
		bible.bindings();
		bible.setCurrentBook();
		if (typeof bibleLegacyPage !== "undefined") {
			bible.currentChapter = initialChapter;
		}
		bible.updateChapters();
		bible.setCurrentChapter();
		if (typeof bibleLegacyPage === "undefined") {
			bible.fetchContent();
		}

	},
	currentFont: 22,
	currentBook: book,
	currentChapter:1,
	currentBookChapters: $("#bookSelect option[value='" + $("#bookSelect").val() + "']").attr("data-chapters"),
	currentVerse:-1,
	currentSearch: '',
	currentStrongs: $("#strongsTog").hasClass("toggleOn"),
	currentParagraph: true,
	bindings: function(){
		$(document).ready(function(){
			$("header nav li a").click(function(e){
				e.preventDefault();
				$(this).toggleClass("toggleOn");
				var id = $(this).attr("id");

				var start = window.location.href;
				var params = start.substring(start.indexOf("?"), start.length);
				console.log(params);

				var toggleOn = $(this).hasClass("toggleOn");
				
				$("#options").toggle();
				if(id=="chooseVerses"){
					$(".searchList").hide();
					$(".bookList").show();
				} else {
					$(".searchList").show();
					$(".bookList").hide();
				}
			

			});

			$("#strongsTog").click(function(e){ 
				$(this).toggleClass("toggleOn");
				$(this).attr("aria-pressed", $(this).hasClass("toggleOn") ? "true" : "false");
				if($(this).hasClass("toggleOn")) {
				    $("input:radio[name=strongs][value=true]").click();
				    bible.currentStrongs=true;
				} else {
					$("input:radio[name=strongs][value=false]").click();
					bible.currentStrongs=false;
				}
				//document.process.submit();
				bible.fetchContent(false);
			});

			$("#wordModal").on("hide.bs.modal", function(){
				if (bible.lexiconRequest) {
					bible.lexiconRequest.abort();
					bible.lexiconRequest = null;
				}
			}).on("hidden.bs.modal", function(){
				if (bible.lexiconTrigger) {
					$(bible.lexiconTrigger).trigger("focus");
				}
			});

			$(document).on("click", ".searchLinks", function(){
				var book = $(this).data("book");
				var chapter = $(this).data("chapter");
				var verse = $(this).data("verse");

				bible.currentBook = book;
				
				bible.currentVerse = verse;

				console.log("chap",bible.currentChapter)
				console.log("verse",bible.currentVerse)
				bible.setCurrentBook();
				bible.currentChapter = chapter;
				bible.updateChapters();
				bible.setCurrentChapter();

				bible.fetchContent(false);
				

			});

			$(document).on("change", "#bookChapter", function(){
				bible.currentChapter = $(this).val();
				bible.fetchContent(false);

			});

			$(document).on("click", ".btn-font", function(){
				var fontCurrent = $(".awesome").css("fontSize");
				
				if($(this).hasClass("fontMinus")){
					bible.changeFont(-1)
				} else {
					bible.changeFont(1)
				}

			});

			$(document).on("click", ".chapterToggleBtn", function(){
				var which = $(this).attr("data-action");
				var next = bible.currentChapter;
				if(which=="prev"){
					next--;
					if(next==0){
						next=1;
					}
				} else {
					next++;
					if(next>$("#bookChapter option:last-child").val()){
						next = $("#bookChapter option:last-child").val();
					}

				}
				bible.currentChapter = next;
				bible.setCurrentChapter(next)
				bible.fetchContent(false)
			});

			$(document).on("click", "#searchBtn", function(){
				bible.currentSearch = $("#searchText").val();
				
				bible.fetchContent(true);
				$("#options").hide();
				$(".searcher .linkBtn").removeClass("toggleOn")

			});

			$(document).on("click",".awesome a.strongs-link",function(e){
				e.preventDefault();
				e.stopPropagation();
				if (bible.lexiconRequest) {
					bible.lexiconRequest.abort();
				}
				bible.lexiconTrigger = this;
				var word = $(this).text().trim();
				var url = new URL($(this).attr("href"), window.location.href);
				var hebrew = url.searchParams.get("language") === "hebrew";
				url.searchParams.set("related", "1");
				$("#wordModalTitle").text(word === "°" ? "Untranslated word (°)" : word);
				$("#wordModalReference").text("Strong's " + (hebrew ? "H" : "G") + url.searchParams.get("num"));
				$("#wordModalResult").text("Loading...");
				$("#wordModal").modal("show");
				bible.lexiconRequest = $.ajax({
					url: url.toString(),
					dataType: "html",
					success: function(data){ $("#wordModalResult").html(data); },
					error: function(xhr, status){
						if (status !== "abort") {
							$("#wordModalResult").text(xhr.responseText || "Unable to load the lexicon entry.");
						}
					},
					complete: function(){ bible.lexiconRequest = null; }
				});
			});

			if(locate!="NULL"){
				if(window.location.href.indexOf("#") > -1){

				} else {
					window.location.href = window.location.href + "#" + locate;
				}
				$("span#"+locate).addClass("highlight");
				console.log(locate);
			}
			$(document).on("click",".awesome span",function(){
				$(this).toggleClass("highlight");
			});

			$(document).on("change", "#bookSelect", function(){
				bible.currentBook = $(this).val();
				var chaps = $("#bookSelect option[value='" + bible.currentBook + "']").attr("data-chapters");

				bible.currentBookChapters = chaps;

				bible.updateChapters(chaps)
				bible.fetchContent(false);
			});
			$("#copyVerseLink").click(function(){
				$("#copyVerses").toggleClass("shown");
				var stringy = "";
				$(".awesome .highlight").each(function(){
					stringy += $(this).html();
				});
				var $test = $(document.createElement("div"));
				$test.html(stringy);
				$test.find("strong").remove();
				$("#copyVerses textarea").html($test.html());
			});

			
		});
	},
	changeFont: function(dir){
		if(dir==1){
			bible.currentFont+=1;
		} else {
			bible.currentFont-=1;
		}

		$(".awesome").css("fontSize", bible.currentFont);
	},
	updateChapters: function(){
		var num = bible.currentBookChapters;

		$("#bookChapter").html("");
		for(var i=0; i<num; i++){
			var $opt = $(document.createElement("option"));
			$opt.val(i+1);
			$opt.html(i+1);
			$("#bookChapter").append($opt);

		}
		//$("#bookChapter option:first-child").text(bible.currentBookChapters)
	},
	fetchContent: function(search){
		if (bible.contentRequest) {
			bible.contentRequest.abort();
		}
		if(search){
			var url = "search.php?s=" + encodeURIComponent(bible.currentSearch);
		} else {
			var url = "fetch.php?book=" + bible.currentBook + "&";
			url += "chapter=" + bible.currentChapter + "&verse=";
			url += bible.currentVerse + "&strongs=" + bible.currentStrongs;
		}
		bible.contentRequest = $.ajax({
			url: url,
			success: function(data){
				$("#loader").html(data);
				if(search){

				} else {
					var idToFind = $("#bookSelect option[value='" + $("#bookSelect").val() + "']").text();
					idToFind += bible.currentChapter + "" + bible.currentVerse;

					console.log(idToFind);
					var verseElement = document.getElementById(idToFind);
					if(verseElement){
						$(verseElement).addClass("highlight");
						verseElement.scrollIntoView();
						document.querySelector("body").scrollTop -= 150;
					}
					

				}


			},
			error: function(xhr, status){
				if (status !== "abort") {
					$("#loader").text(xhr.responseText || "Unable to load Bible content.");
				}
			}
		})

	},
	setCurrentBook:function(){
		$("#bookSelect").val(bible.currentBook);
		bible.currentBookChapters = $("#bookSelect option[value='" + $("#bookSelect").val() + "']").attr("data-chapters");
		bible.currentChapter = 1;
	},
	setCurrentChapter: function(){
		$("#bookChapter").val(bible.currentChapter)
	}

}

bible.init();

