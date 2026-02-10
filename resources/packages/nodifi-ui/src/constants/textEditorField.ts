import FormatAlignCenter from '@mui/icons-material/FormatAlignCenter';
import FormatAlignJustify from '@mui/icons-material/FormatAlignJustify';
import FormatAlignLeft from '@mui/icons-material/FormatAlignLeft';
import FormatAlignRight from '@mui/icons-material/FormatAlignRight';
import { TextEditorAlignOptions, TextEditorHeadingOptions } from '../types';

export const TIPTAP_HEADINGS_DEFAULT = 'paragraph';

export const TextEditorHeadings: TextEditorHeadingOptions[] = [
  { label: 'Paragraph', value: 'paragraph' },
  { label: 'Heading 1', value: 1 },
  { label: 'Heading 2', value: 2 },
  { label: 'Heading 3', value: 3 },
  { label: 'Heading 4', value: 4 },
  { label: 'Heading 5', value: 5 },
  { label: 'Heading 6', value: 6 },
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
