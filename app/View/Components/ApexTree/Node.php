<?php

declare(strict_types=1);

namespace App\View\Components\ApexTree;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;

readonly class Node
{
    public function __construct(
        public string $id,
        public Content $content,
        /** @var array<array-key, Node> $children */
        public ?array $children = null,
    ) {}

    public static function fromNodeData(NodeData $nodeData): self
    {
        if (empty($nodeData->children->all())) {
            return new Node(
                id: $nodeData->id,
                content: Content::fromNodeData($nodeData)
            );
        }

        return new Node(
            id: $nodeData->id,
            content: Content::fromNodeData($nodeData),
            children: array_map(self::fromNodeData(...), $nodeData->children->all()),
        );
    }

    public function withRootNodeColours(
        string $colour,
        string $textColour,
    ): self {
        return new self(
            id: $this->id,
            content: $this->content->withColours(
                $colour,
                $textColour
            ),
            children: $this->children,
        );
    }
}
