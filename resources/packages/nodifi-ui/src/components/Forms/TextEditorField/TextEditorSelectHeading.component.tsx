import { MenuItem, Select, SelectChangeEvent, Tooltip } from '@mui/material';
import { Level } from '@tiptap/extension-heading';
import { useCallback, useState } from 'react';
import { TextEditorHeadings, TIPTAP_HEADINGS_DEFAULT } from '../../../constants';
import { useTextEditorFieldContext } from './TextEditorFieldProvider.component';

export const TextEditorSelectHeading = () => {
  const [tooltipOpen, setTooltipOpen] = useState(false);

  const { editor } = useTextEditorFieldContext();

  const handleChange = useCallback(
    (event: SelectChangeEvent) => {
      if (event.target.value === TIPTAP_HEADINGS_DEFAULT) {
        editor?.chain().setParagraph().focus().run();
      } else {
        editor
          ?.chain()
          .setHeading({
            level: parseInt(event.target.value) as Level,
          })
          .focus()
          .run();
      }
    },
    [editor]
  );

  return (
    <Tooltip open={tooltipOpen} title="Headings" placement="top" arrow>
      <div>
        <Select
          value={editor?.getAttributes('heading').level || TIPTAP_HEADINGS_DEFAULT}
          size="small"
          sx={{ width: 160, height: '100%' }}
          onMouseEnter={() => setTooltipOpen(true)}
          onMouseLeave={() => setTooltipOpen(false)}
          onClick={() => setTooltipOpen(false)}
          disabled={!editor?.isEditable}
          onChange={handleChange}
        >
          {TextEditorHeadings.map((head) => (
            <MenuItem value={head.value} key={head.value}>
              {head.label}
            </MenuItem>
          ))}
        </Select>
      </div>
    </Tooltip>
  );
};
