import { LinkMenuHandler } from '@/components/Forms/TextEditorField';
import { TextEditorAlignOptions, TextEditorHeadingOptions } from '@/types';
import FormatAlignCenter from '@mui/icons-material/FormatAlignCenter';
import FormatAlignJustify from '@mui/icons-material/FormatAlignJustify';
import FormatAlignLeft from '@mui/icons-material/FormatAlignLeft';
import FormatAlignRight from '@mui/icons-material/FormatAlignRight';
import Link from '@tiptap/extension-link';
import TextAlign from '@tiptap/extension-text-align';
import Underline from '@tiptap/extension-underline';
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

export const TextEditorExtensions = [
  StarterKit.configure(),
  Underline,
  TextAlign.configure({
    types: ['heading', 'paragraph'],
  }),
  Link,
  LinkMenuHandler,
];
