import { LinkMenuHandler } from '@/components/Forms/TextEditorField';
import { typography } from '@/themes';
import { TextEditorAlignOptions, TextEditorHeadingOptions } from '@/types';
import { FormatAlignCenter, FormatAlignJustify, FormatAlignLeft, FormatAlignRight } from '@mui/icons-material';
import BulletList from '@tiptap/extension-bullet-list';
import Heading from '@tiptap/extension-heading';
import Link from '@tiptap/extension-link';
import OrderedList from '@tiptap/extension-ordered-list';
import Paragraph from '@tiptap/extension-paragraph';
import TextAlign from '@tiptap/extension-text-align';
import Underline from '@tiptap/extension-underline';
import { mergeAttributes } from '@tiptap/react';
import StarterKit from '@tiptap/starter-kit';

export const TIPTAP_HEADINGS_DEFAULT = 'paragraph';

export const TextEditorHeadings: TextEditorHeadingOptions[] = [
  { label: 'Paragraph', value: 'paragraph' },
  { label: 'Heading1', value: 1 },
  { label: 'Heading2', value: 2 },
  { label: 'Heading3', value: 3 },
  { label: 'Heading4', value: 4 },
  { label: 'Heading5', value: 5 },
  { label: 'Heading6', value: 6 },
];

export const TextEditorAlignmentOptions: TextEditorAlignOptions[] = [
  {
    value: 'left',
    label: 'Left',
    icon: FormatAlignLeft,
  },
  {
    value: 'center',
    label: 'Center',
    icon: FormatAlignCenter,
  },
  {
    value: 'right',
    label: 'Right',
    icon: FormatAlignRight,
  },
  {
    value: 'justify',
    label: 'Justify',
    icon: FormatAlignJustify,
  },
];

/**
 * Adds inline styles to base HTML fields within the TextEditor to ensure
 * they follow desired nodifi-react typography. Dependent on the typography
 * file as loading the set style applied to each of the h1->h6 fields. Will
 * be redundant if we move away from the tailwind preflight
 *
 * @returns array
 */
export const TextEditorStyleOverrides = () => {
  const toCssString = (key: string, value: string) =>
    `${key.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase()}: ${value};`;
  const headings = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
  const newLineMargin = 'margin: 14px 0;';
  const listStyles = 'padding-inline-start: 20px; list-style: revert;';

  return [
    Paragraph.configure({
      HTMLAttributes: {
        style: newLineMargin,
      },
    }),
    Heading.extend({
      levels: [1, 2, 3, 4, 5, 6],
      renderHTML({ node, HTMLAttributes }) {
        const level = this.options.levels.includes(node.attrs.level) ? node.attrs.level : this.options.levels[0];
        const objectKey: string = `${headings[level - 1]}`;
        const headingStyleObject = Object.entries(typography).find((index) => `${index[0]}` === objectKey);
        const headingCssString = headingStyleObject
          ? Object.entries(headingStyleObject[1]).map(([key, value]) => toCssString(key, value))
          : '';

        return [
          `h${level}`,
          mergeAttributes(this.options.HTMLAttributes, HTMLAttributes, {
            style: `${newLineMargin} ${headingCssString}`,
          }),
          0,
        ];
      },
    }).configure({ levels: [1, 2, 3, 4, 5, 6] }),

    OrderedList.configure({
      HTMLAttributes: {
        style: listStyles,
      },
    }),

    BulletList.configure({
      HTMLAttributes: {
        style: listStyles,
      },
    }),
  ];
};

export const TextEditorExtensions = [
  StarterKit.configure({
    paragraph: false,
    heading: false,
    orderedList: false,
    bulletList: false,
  }),
  Underline,
  TextAlign.configure({
    types: ['heading', 'paragraph'],
  }),
  Link,
  LinkMenuHandler,
  ...TextEditorStyleOverrides(),
];
