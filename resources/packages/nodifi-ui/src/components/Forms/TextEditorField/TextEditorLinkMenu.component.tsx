import { Button, Fade, Paper, Popper, type PopperProps, Stack, TextField } from '@mui/material';
import { Editor, getMarkRange, getMarkType } from '@tiptap/core';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FieldWrapper } from '../FieldWrapper/FieldWrapper.component';

interface TextEditorLinkMenuProps extends PopperProps {
  editor: Editor;
}

export const TextEditorLinkMenu = ({ editor, ...rest }: TextEditorLinkMenuProps) => {
  const [textValue, setTextValue] = useState('');
  const [hrefValue, setHrefValue] = useState('');

  const linkRange = useMemo(
    () => getMarkRange(editor.state.selection.$from, getMarkType('link', editor.schema)),
    [editor]
  );
  const linkText = useMemo(
    () => linkRange && editor.state.doc.textBetween(linkRange.from, linkRange.to),
    [linkRange, editor]
  );
  const selectedText = useMemo(
    () => editor.state.doc.textBetween(editor.state.selection.$from.pos, editor.state.selection.$to.pos),
    [editor.state]
  );

  const onClose = useCallback(() => {
    editor.commands.closeLinkMenu();
    setTextValue('');
    setHrefValue('');
  }, [editor, setHrefValue, setTextValue]);

  const onSave = useCallback(() => {
    if (!textValue || !hrefValue) {
      onClose();
      return;
    }

    editor
      .chain()
      .extendMarkRange('link')
      .insertContent({
        type: 'text',
        marks: [
          {
            type: 'link',
            attrs: {
              href: hrefValue,
            },
          },
        ],
        text: textValue,
      })
      .setLink({
        href: hrefValue,
      })
      .focus()
      .run();

    onClose();
  }, [editor, onClose, textValue, hrefValue]);

  useEffect(() => {
    const text = linkText || selectedText;
    const href = editor.isActive('link') ? editor.getAttributes('link').href : '';

    setHrefValue(href);
    setTextValue(text);
  }, [editor, linkText, selectedText]);

  return (
    <Popper
      sx={{ zIndex: 4 }}
      modifiers={[
        {
          name: 'offset',
          options: {
            offset: [0, 6],
          },
        },
        {
          name: 'preventOverflow',
          enabled: true,
          options: {
            altAxis: true,
            boundary: 'clippingParents',
            padding: 8,
          },
        },
      ]}
      transition
      onClick={(e) => e.stopPropagation()}
      {...rest}
    >
      {({ TransitionProps }) => (
        <Fade {...TransitionProps}>
          <Paper sx={{ padding: 2 }}>
            <Stack>
              <FieldWrapper
                label="Text"
                fieldId="linkText"
                renderField={() => (
                  <TextField
                    value={textValue}
                    onChange={(event) => setTextValue(event.target.value)}
                    variant="outlined"
                    size="small"
                    fullWidth
                  />
                )}
              />
              <FieldWrapper
                label="Link"
                fieldId="link"
                renderField={() => (
                  <TextField
                    value={hrefValue}
                    onChange={(event) => setHrefValue(event.target.value)}
                    variant="outlined"
                    size="small"
                    fullWidth
                    required
                  />
                )}
              />
            </Stack>
            <Stack direction="row" justifyContent="space-between">
              <Button variant="outlined" size="small" onClick={onClose}>
                Cancel
              </Button>

              <Button variant="contained" size="small" onClick={onSave}>
                Save
              </Button>
            </Stack>
          </Paper>
        </Fade>
      )}
    </Popper>
  );
};
