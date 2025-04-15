import ExpandMore from '@mui/icons-material/ExpandMore';
import Search from '@mui/icons-material/Search';
import {
  Collapse,
  Divider,
  InputAdornment,
  List,
  ListItem,
  ListItemButton,
  ListItemIcon,
  ListItemText,
  Stack,
  TextField,
  Typography,
} from '@mui/material';
import { memo, useCallback, useMemo, useState } from 'react';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { Motion } from '../common/Motion';

export interface SmsTemplateSearchProps {
  categories?: App.SMS.Data.Responses.TemplateCategory[];
  onClick?: (template: App.SMS.Data.Responses.Template) => void;
}

export const SmsTemplateRow = memo(({ row }: { row: App.SMS.Data.Responses.Template }) => {
  return (
    <ListItem disablePadding>
      <ListItemText
        primary={row.name}
        primaryTypographyProps={{
          variant: 'body2',
        }}
        secondary={
          <Typography
            variant={'small'}
            textOverflow={'ellipsis'}
            overflow={'hidden'}
            sx={{
              display: '-webkit-box',
              WebkitLineClamp: '2',
              WebkitBoxOrient: 'vertical',
            }}
          >
            {row.text}
          </Typography>
        }
      />
    </ListItem>
  );
});

export const SmsTemplateSearch = ({ categories, onClick }: SmsTemplateSearchProps) => {
  const [openItems, setOpenItems] = useState<string[]>([]);
  const [filter, setFilter] = useState('');

  const filterTemplates = useMemo(() => {
    return (
      categories
        ?.flatMap((category) => category.templates)
        ?.filter((item) => item.name.includes(filter) || item.text.includes(filter)) ?? []
    );
  }, [categories, filter]);

  const handleClickParent = useCallback(
    (item: App.SMS.Data.Responses.TemplateCategory) => {
      if (openItems.includes(item.id)) {
        setOpenItems(openItems.filter((id) => id !== item.id));
        return;
      }

      setOpenItems([...openItems, item.id]);
    },
    [setOpenItems, openItems]
  );

  return (
    <Stack direction={'column'} divider={<Divider />}>
      <FieldWrapper
        fieldId={'search'}
        sx={{ paddingX: 3 }}
        renderField={() => (
          <TextField
            size={'large'}
            placeholder={'Search'}
            onChange={(event) => setFilter(event.target?.value)}
            InputProps={{
              startAdornment: (
                <InputAdornment position={'start'}>
                  <Search fontSize={'medium'} />
                </InputAdornment>
              ),
            }}
          />
        )}
      />

      {!filterTemplates.length && (
        <ListItem alignItems={'center'}>
          <ListItemText
            primary={'No templates found.'}
            primaryTypographyProps={{
              variant: 'body1',
              align: 'center',
            }}
          />
        </ListItem>
      )}

      {!filter &&
        categories?.map((templateCategory) => (
          <List key={templateCategory.id} disablePadding>
            <ListItemButton onClick={() => handleClickParent(templateCategory)} sx={{ paddingInline: 3 }} divider>
              <ListItemText
                primary={templateCategory.name}
                primaryTypographyProps={{
                  variant: 'small',
                  fontWeight: '600',
                  color: 'text.secondary',
                }}
              />
              <ListItemIcon sx={{ justifyContent: 'flex-end' }}>
                <Motion key={templateCategory.id} type={'rotate'} animate={openItems.includes(templateCategory.id)}>
                  <ExpandMore />
                </Motion>
              </ListItemIcon>
            </ListItemButton>
            <Collapse in={openItems.includes(templateCategory.id)} timeout={'auto'} unmountOnExit>
              {templateCategory.templates.map((template) => (
                <ListItemButton key={template.id} onClick={() => onClick?.(template)} divider sx={{ paddingInline: 3 }}>
                  <SmsTemplateRow row={template} />
                </ListItemButton>
              ))}
            </Collapse>
          </List>
        ))}

      {filter &&
        !!filterTemplates.length &&
        filterTemplates.map((template) => (
          <ListItemButton key={template.id} onClick={() => onClick?.(template)} divider>
            <SmsTemplateRow row={template} />
          </ListItemButton>
        ))}
    </Stack>
  );
};
