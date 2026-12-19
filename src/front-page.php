<?php
get_header();  
include "/php/functions.php";
global $post;
$postID = get_the_ID();
$headings = getHeadersFromBlocks($postID);
$paragraphs = getParagraphsFromBlocks($postID);
$content = parse_blocks($post->post_content);

?>
  <main>
    <section class="hero dark">
    </section>
    <section class = "intro dark">
  <div class="hero-fp-text">
        <h2>
          Eine wichtige Info zum Kunstmue 2027
        </h2>
        <p>
          <strong>
          Liebe Freundinnen und Freunde des Kunstmues!
          </strong>
        </p>
        <p>
          Wie ihr vielleicht schon bemerkt habt, ist es momentan etwas ruhig um uns geworden. Normalerweise stecken wir um diese Zeit schon mitten in den Vorbereitungen für die nächste Festivalausgabe. Dieses Jahr ist das allerdings ein bisschen anders. Um zu erklären, warum, möchten wir ein bisschen zurückblicken.
        </p>
        <h3>Ein Blick zurück</h3>
  <p>
    Die meisten von uns helfen beim Kunstmue mit, seit wir überhaupt auf Festivals gehen dürfen. 2022 haben wir
    den Vorstand von den Kunstmue-Gründern übernommen, die wir mittlerweile liebevoll die
    „Kunstmue-Pensionisten“ nennen. Seitdem haben wir unglaublich viel erlebt und gelernt, neue Freundschaften
    geschlossen und unzählige wunderbare Erinnerungen geschaffen.
  </p>
  <p>
    Wir haben diese Zeit wirklich geliebt: die Vorfreude, wenn sich das Festivalgelände langsam füllt, die Bands,
    die Stimmung, die vielen bekannten und neuen Gesichter, die Begegnungen, die kleinen Momente und vor allem
    das Gefühl, gemeinsam etwas auf die Beine gestellt zu haben. Denn es sind die Menschen, die das Kunstmue ausmachen.
  </p>

  <h3>Warum wir eine Pause brauchen</h3>
  <p>
    Die letzten Jahre haben uns aber auch einiges abverlangt. Ein Festival zu organisieren kostet enorm viel Zeit,
    Energie und Verantwortung. Auch wenn wir das immer gerne investiert haben, ist dabei einiges zusammengekommen.
  </p>
  <p>
    Wir engagieren uns ehrenamtlich und aus Überzeugung für das Kunstmue. Wir sind selbst damit aufgewachsen und
    glauben daran, dass es im Salzkammergut einen Platz für alternative Kultur geben muss: einen Ort, an dem Menschen
    unabhängig von ihrem Geldbörserl gemeinsam Musik und Kultur erleben können. Und wir möchten, dass auch die
    nächste Generation diese Erfahrungen noch machen kann.
  </p>
  <p>
    Dafür braucht es viele freiwillige Helfer:innen, die diese Überzeugung teilen. Einige unserer langjährigen
    Mitglieder haben sich in ihre wohlverdiente Festivalpension verabschiedet, und leider kommen zu wenige neue
    Helfer:innen nach. Wenn immer mehr Aufgaben auf immer weniger Schultern liegen, geht das auf Dauer an die Substanz.
  </p>
  <p>
    Auch finanziell wird es zunehmend schwieriger, ein Festival bei freiem Eintritt zu stemmen. Die Kosten steigen,
    während wir uns nach wie vor großteils über freiwillige Spenden am Eingang und den Getränkeverkauf finanzieren.
    Dabei schwingt immer die Sorge mit, dass uns schon ein verregnetes Wochenende mit weniger Besucher:innen
    finanziell schnell an unsere Grenzen bringen könnte.
  </p>
  <p>
    Wir haben in den letzten Jahren wirklich alles gegeben: für das bestmögliche Festivalerlebnis, für die
    finanzielle Sicherheit des Vereins und dafür, neue Menschen für das Kunstmue zu begeistern. Das hat viel
    Energie gekostet, und wir merken, dass es Zeit ist, sie wieder aufzuladen.
  </p>

  <h3>Was das für 2027 bedeutet</h3>
  <p>
    Wir haben uns entschlossen, 2027 eine Pause vom großen Festivalbetrieb einzulegen. Stattdessen setzen wir
    kleinere Formate mit weniger Aufwand um, zum Beispiel ein oder mehrere Konzerte an einer anderen Location.
    Termine kündigen wir hier und auf <a class="golden-text" target="_blank" href="https://www.instagram.com/kunstmue">Instagram</a> an.
  </p>
  <p>
    Die gewonnene Zeit nutzen wir, um unsere Batterien aufzuladen und darüber nachzudenken, wie ein Festival auch
    in Zukunft bei freiem Eintritt und ohne finanzielles Bauchweh funktionieren kann. Vor allem möchten wir uns
    wieder auf das konzentrieren, was uns ursprünglich zusammengebracht hat: die Freude an der Sache und das
    gemeinsame Schaffen!
  </p>
  <p>
    Deshalb wollen wir auch das Gemeinschaftsgefühl im Verein stärken, Ausflüge machen und Zeit miteinander
    verbringen, bei der der Spaß im Vordergrund steht und nicht die Organisation. Und vielleicht finden sich dabei
    ja auch ein paar neue Gesichter, die Lust haben, Teil des Kunstmues zu werden. :)
  </p>

  
  <h3>2028: 25 Jahre Kunstmue!</h3>
  <p>Zum Jubiläum möchten wir das Festival frisch gestärkt und mit neuer Energie wieder in seiner gewohnten Form veranstalten.</p>
  

  <p>
    Wir hoffen, dass ihr unsere Entscheidung nachvollziehen könnt und uns auch auf diesem etwas anderen Weg
    begleitet. Denn das Kunstmue lebt nicht nur von einem Festivalwochenende im Jahr, sondern vor allem von den
    Menschen, die dahinterstehen!
  </p>

    <h3>Erzählt uns davon!</h3>
  <p>
    Was verbindet ihr persönlich mit dem Kunstmue, und was wünscht ihr euch für die Zukunft? Und an alle, die selbst
    ehrenamtlich Festivals oder Kulturveranstaltungen organisieren: Wie geht es euch gerade, und vor welchen
    Herausforderungen steht ihr?
  </p>
  <p>
    Schreibt uns auf
    <a class="golden-text" target="_blank" href="https://www.instagram.com/kunstmue">Instagram</a>. Und wenn du Lust hast, beim Kunstmue mitzumachen: Melde dich,
    wir freuen uns über jedes neue Gesicht!
  </p>

  <p>Euer Kunstmue-Vorstand &lt;3</p>
</div>



        
        <div class="hero-fp-header">
            <div>
                <h2><?php echo $headings[1]['text']; ?></h2>
            </div>
            <div>
                <h2><?php echo $headings[2]['text']; ?></h2>
            </div>
            <div>
                <h2><?php echo $headings[3]['text']; ?></h2>
            </div>
        </div>

        <div class="hero-fp-text">
          <?php echo $paragraphs[0]; ?>
          <?php echo $paragraphs[1]; ?>
        </div>
<?php
  $query = new WP_Query( array( 'pagename' => 'FACTS' ) );
?>
        <a class="btn" href="<?php echo get_permalink( $query->post ); ?>">Mehr dazu</a>
      </div>
    </section>
    <section class="below">
    
    <h2 class="white"><?php echo $headings[4]['text']; ?></h2>
      <div class="video-container">
        <iframe src="https://www.youtube.com/embed/8vhV0w_7fXk?si=S-k4Pi0KvRKeYC50" title="YouTube video player" frameborder="0" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin"></iframe>
      </div>

    </section>

  </main>

  <?php get_footer(); ?>

</body>
</html>