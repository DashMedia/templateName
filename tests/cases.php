<?php
/* The tags to try and what each must give. "was" is what the last published version gave, where that differed. */
return array(
    'prepare' => function ($modx, $site) {
        $ids = array();
        $content = '<body class="[[*template:templateName]]">';
        foreach (array('spaces' => 'Two Column PAGE', 'one' => 'Home', 'odd' => "It's 50% – Größe_a-b", 'gone' => 'Gone') as $key => $name) {
            $template = $modx->newObject('modTemplate');
            $template->fromArray(array('templatename' => $name, 'content' => '<html>[[*content]]</html>'));
            $template->save();
            $ids[$key] = $template->get('id');
        }
        foreach (array('spaces' => $ids['spaces'], 'none' => 0, 'gone' => $ids['gone']) as $key => $template) {
            $page = $modx->newObject('modResource');
            $page->fromArray(array('pagetitle' => $key, 'alias' => $key, 'published' => 1, 'template' => $template, 'content' => $content, 'context_key' => 'web'));
            $page->save();
            $ids['page_' . $key] = $page->get('id');
        }
        $modx->removeObject('modTemplate', $ids['gone']);
        return $ids;
    },
    'cases' => function ($ids) {
        $crash = array('crash' => 'member function get\(\) on null');
        return array(
            'as an output modifier' => array('tag' => '<body class="[[*template:templateName]]">', 'page' => $ids['page_spaces'], 'expect' => '<body class="two_column_page">'),
            'as a snippet' => array('tag' => "[[templateName? &input=`{$ids['spaces']}`]]", 'expect' => 'two_column_page'),
            'uncached' => array('tag' => "[[!templateName? &input=`{$ids['spaces']}`]]", 'expect' => 'two_column_page'),
            'one word' => array('tag' => "[[templateName? &input=`{$ids['one']}`]]", 'expect' => 'home'),
            'other characters are left alone' => array('tag' => "[[templateName? &input=`{$ids['odd']}`]]", 'expect' => "it's_50%_–_größe_a-b"),
            'twice in one page' => array('tag' => "[[!templateName? &input=`{$ids['one']}`]] [[!templateName? &input=`{$ids['spaces']}`]]", 'expect' => 'home two_column_page'),
            'followed by another modifier' => array('tag' => '[[*template:templateName:ucase]]', 'page' => $ids['page_spaces'], 'expect' => 'TWO_COLUMN_PAGE'),
            'page with no template' => array('tag' => '[[*template:templateName]]', 'page' => $ids['page_none'], 'expect' => '0', 'was' => $crash),
            'page whose template was deleted' => array('tag' => '[[*template:templateName]]', 'page' => $ids['page_gone'], 'expect' => (string) $ids['gone'], 'was' => $crash),
            'snippet with a deleted template' => array('tag' => "[[templateName? &input=`{$ids['gone']}`]]", 'expect' => '', 'was' => $crash),
            'snippet with zero' => array('tag' => '[[templateName? &input=`0`]]', 'expect' => '', 'was' => $crash),
            'snippet with a blank' => array('tag' => '[[templateName? &input=``]]', 'expect' => '', 'was' => $crash),
            'snippet with no input' => array('tag' => '[[templateName]]', 'expect' => '', 'was' => $crash),
            'snippet with a name, not an ID' => array('tag' => '[[templateName? &input=`Home`]]', 'expect' => '', 'was' => $crash),
        );
    },
    'pages' => function ($ids) {
        return array(
            'page with a template' => array('id' => $ids['page_spaces'], 'has' => array('<html><body class="two_column_page"></html>')),
            'page with no template' => array('id' => $ids['page_none'], 'has' => array('<body class="0">'), 'was' => array('status' => 500, 'has' => array())),
            'page whose template was deleted' => array('id' => $ids['page_gone'], 'has' => array('<body class="' . $ids['gone'] . '">'), 'was' => array('status' => 500, 'has' => array())),
        );
    },
);
