<!DOCTYPE html>
<html lang="en-GB">

<head>
    <?php $desc = "portfolio" ?>
    <?php include __DIR__ . '/back_end/head.php'; ?>  
</head>

<body>
<header>
    <?php include __DIR__ . '/back_end/navbar.php'; ?>
</header>

<section class="topic">
    <h2 id="academic" class="topic_title">
        Academic projects
    </h2>

    <section id="academic_text" class="topic_text">

        <section class="text_image_group topic_text" id="transcripto_poster">
            <a class="group_link" href="back_end/assets/project_transcripto.pdf" title="See PDF" target="_blank">
                <img class="group_image" src="back_end/assets/project_transcripto.png" alt="Vulgarisation poster">
            </a>
            <div class="group_text">
                <h3 class="project">
                    Transcriptomics - Outreach poster
                </h3>
                <div class="year">
                    2026
                </div>
                <div class="description">
                    <i>
                        Assignment completed during my curriculum at INSA Lyon, in collaboration with Louis Bertrand, Jade Husson, and Elsa Vrielynck, under the guidance of Dr. Rita Rebollo.
                    </i><br>
                    Vulgarisation poster to summarise transcriptomics key concepts, namely epigenetics, splicing methods, single-cell RNA sequencing, and GRN inference. 
                    An interesting project to work on scientific communication within of academia, as well as summarising a master-level class to easily palpable content.
                </div>
            </div>
        </section>



        <section class="text_image_group topic_text" id="biomath4">
            <a class="group_link" href="back_end/assets/project_biomath4.html" title="See Notebook" target="_blank">
                <img class="group_image" src="back_end/assets/project_biomath4.png" alt="Front page of the project">
            </a>
            <div class="group_text">
                <h3 class="project">
                    Biomathematics: Partial Differential Equations - Conducing a numerical analysis
                </h3>
                <div class="year">
                    2025
                </div>
                <div class="description">
                    <i>
                        Research project during my curriculum at INSA Lyon,
                        conducted in collaboration with Lucie Galéa and Yasmine Hadra, under the guidance of Dr. Samuel Bernard.
                    </i><br>
                    Review of an academic paper theoretical basis and reproduction of the numerical analysis under python.
                    The paper studied (<a href="https://doi.org/10.1016/j.ecolmodel.2005.07.018">Almeida et al., 2006</a>) was on the application of Finite Element method to a population dynamic problem (Insect migration under different conditions, while accounting for the Allee Effect).
                    The FEM is a common technique to study complex systems in other branches of engineering (e.g.: mechanical, civil, energetical) but is hardly ever used in bioinformatics and biological modelling.
                    I personally worked on the development and implementation of the FEM, which had not been covered in my classes, thus allowing me to expand my numerical modelling and coding skills.
                </div>
            </div>
        </section>    
        


        <section class="text_image_group topic_text" id="bio_cell">
            <a class="group_link" href="back_end/assets/project_bio_cell.pdf" title="See PDF" target="_blank">
                <img class="group_image" src="back_end/assets/project_bio_cell.png" alt="Research poster">
            </a>
            <div class="group_text">
                <h3 class="project">
                    Cellular Biology - Study of the role of H<sub>2</sub>O<sub>2</sub> in murine macrophages
                </h3>
                <div class="year">
                    2025
                </div>
                <div class="description">
                    <i>
                        Research project during my curriculum at INSA Lyon, conducted in collaboration with Lucie Galéa, Aurélien Gilquin, and Elsa Vrielynck, under the guidance of Dr. Mélanie Ribeiro-Lopes.
                    </i><br>
                    Experimental design and conduction to study the role of H<sub>2</sub>O<sub>2</sub> in the inflammation process. The project was designed to gain greater insight into the cell mechanisms related to inflammation, the research process, and the creation of a research poster.
                    This project was particularly interesting to discover the norms of academic publication and communication, as well as the use of scientific image analysis tools and softwares.
                </div>
            </div>
        </section>

        <section class="text_image_group topic_text" id="fisheries">
            <a class="group_link" href="back_end/assets/project_fisheries_article.pdf" title="See Article" target="_blank">
                <img class="group_image" src="back_end/assets/project_fisheries_article.png" alt="Article front page">
            </a>
            <div class="group_text">
                <h3 class="project">
                    Numerical Modelling - Fisheries project and Article
                </h3>
                <div class="year">
                    2024
                </div>
                <div class="description">
                    <i>
                        Research project during my curriculum at INSA Lyon, conducted in collaboration with Chaïmaa Aouame, Aya Nait-Nadir, and Anh Hung Ngô, under the guidance of Dr. Camille Carvalho and Dr. Elie Bretin.
                    </i><br>
                    Month-long research project on numerical modelling–my very first encounter with this subject and the one that made me come to love it–applied to fish stock monitoring in the context of fisheries, based on (<a href="https://doi.org/10.1139/F09-188">Auger et al., 2010</a>) and (<a href="https://www.researchgate.net/publication/360797078_Modelisation_des_systemes_de_pecheries_La_Gazette_de_la_Societe_Mathematiques_de_France_172_avril_2022">Moussaoui, 2022</a>).
                    This class had an important social studies component as well, which brought us to write a journalistic article on the matter of the social-ecological necessary transition within the fishing industry.
                    We conducted several interviews, of leading researchers and fishing industrialists alike; all my gratitude to Pr. Ali Moussaoui and Capt. Abdellah Ouijjane for their time and insights.
                    <br><br>
                    The interactive notebook is available to download <a href="back_end/assets/project_fisheries.ipynb">here</a>.
                </div>
            </div>
        </section>


    </section>
</section>
<hr>


</body>
</html>