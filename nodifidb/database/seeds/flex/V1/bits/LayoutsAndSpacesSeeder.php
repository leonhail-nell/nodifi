<?php

namespace Database\Seeds\Flex\V1\Bits;

class LayoutsAndSpacesSeeder extends BaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->seedLayouts();
        $this->seedSpaces();
        $this->mapLayoutAndSpaces();
    }

    private function seedLayouts() {
        $this->insert('layouts', $this->layouts);
    }

    private function seedSpaces() {
        $this->insert('spaces', $this->spaces);
    }

    private function mapLayoutAndSpaces() {
        $mapping = [
            'FullWidth1'    => ['Header', 'Footer', 'Page'],
            'LeftSideBar1'  => ['Header', 'Footer', 'Page', 'LeftSideBar',],
            'RightSideBar1' => ['Header', 'Footer', 'Page', 'RightSideBar'],
            'DualSideBar1'  => ['Header', 'Footer', 'Page', 'LeftSideBar', 'RightSideBar'],
        ];

        $layout_spaces = [];
        foreach ($mapping as $layout => $spaces)
        {
            $layout_id = $this->get('layouts', ['name' => $layout])->id;

            foreach ($spaces as $space)
            {
                $space_id = $this->get('spaces', ['name' => $space])->id;
                $layout_spaces[] = ['layout_id' => $layout_id, 'space_id' => $space_id];
            }
        }

        $this->insert('layout_space', $layout_spaces);
    }
}
