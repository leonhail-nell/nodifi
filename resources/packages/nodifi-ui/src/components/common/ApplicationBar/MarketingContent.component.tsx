import RemoveCircleOutline from '@mui/icons-material/RemoveCircleOutline';
import { Autocomplete, FormControlLabel, IconButton, Stack, Switch, TextField, Typography } from '@mui/material';
import { memo, useCallback, useState } from 'react';

interface MarketingTag {
  id: string;
  name: string;
}

interface TagItemProps {
  tag: MarketingTag;
  onDelete: (id: string) => void;
}

// TODO: Mock data for development - to be replaced with API hook
const mockMarketingSettings = {
  marketingConsent: true,
  stayInTouch: false,
};

const mockExistingTags: MarketingTag[] = [
  { id: '1', name: 'Asset Finance: Stay in Touch' },
  { id: '2', name: 'Lead Nurture - Car Finance' },
  { id: '3', name: 'Lead Nurture - Equipment Finance' },
  { id: '4', name: 'Hot Lead Accelerator' },
];

const mockAvailableTags: MarketingTag[] = [
  { id: '5', name: 'Happy Birthday' },
  { id: '6', name: 'Next Asset Opportunity' },
  { id: '7', name: 'Business Loan & Working Capital' },
];

const MarketingSwitch = memo(
  ({ label, checked, onChange }: { label: string; checked: boolean; onChange: (checked: boolean) => void }) => (
    <FormControlLabel
      control={<Switch checked={checked} onChange={(_, value) => onChange(value)} />}
      label={<Typography variant="body2">{label}</Typography>}
      sx={{ ml: 0 }}
    />
  )
);

const TagItem = memo(({ tag, onDelete }: TagItemProps) => (
  <Stack
    direction="row"
    alignItems="center"
    justifyContent="space-between"
    sx={{ py: 1.5, borderBottom: 1, borderColor: 'grey.300' }}
  >
    <Typography variant="body2">{tag.name}</Typography>
    <IconButton
      size="small"
      onClick={() => onDelete(tag.id)}
      aria-label={`Remove ${tag.name} tag`}
      sx={{ color: 'error.main' }}
    >
      <RemoveCircleOutline sx={{ fontSize: 20 }} />
    </IconButton>
  </Stack>
));

export const MarketingContent = () => {
  // TODO: Replace with useMarketingDetails hook when API is ready
  const [marketingConsent, setMarketingConsent] = useState(mockMarketingSettings.marketingConsent);
  const [stayInTouch, setStayInTouch] = useState(mockMarketingSettings.stayInTouch);
  const [tags, setTags] = useState<MarketingTag[]>(mockExistingTags);

  const handleConsentChange = useCallback((checked: boolean) => {
    setMarketingConsent(checked);
    // TODO: API mutation when backend is ready
  }, []);

  const handleStayInTouchChange = useCallback((checked: boolean) => {
    setStayInTouch(checked);
    // TODO: API mutation when backend is ready
  }, []);

  const handleDeleteTag = useCallback((tagId: string) => {
    setTags((prev) => prev.filter((tag) => tag.id !== tagId));
    // TODO: API mutation when backend is ready
  }, []);

  const handleAddTag = useCallback((newTag: MarketingTag | string) => {
    if (typeof newTag === 'string') {
      setTags((prev) => [...prev, { id: `custom-${Date.now()}`, name: newTag }]);
    } else {
      setTags((prev) => [...prev, newTag]);
    }
    // TODO: API mutation when backend is ready
  }, []);

  // Filter available tags to exclude already-added tags
  const availableOptions = mockAvailableTags.filter((option) => !tags.some((tag) => tag.id === option.id));

  return (
    <Stack spacing={2}>
      <Typography variant="h6">Marketing</Typography>

      <Stack spacing={1}>
        <MarketingSwitch label="Marketing Consent" checked={marketingConsent} onChange={handleConsentChange} />
        <MarketingSwitch label="Stay In Touch" checked={stayInTouch} onChange={handleStayInTouchChange} />
      </Stack>

      <Typography variant="body2" fontWeight={600}>
        Tags
      </Typography>

      <Stack spacing={0}>
        {tags.map((tag) => (
          <TagItem key={tag.id} tag={tag} onDelete={handleDeleteTag} />
        ))}
      </Stack>

      <Autocomplete
        options={availableOptions}
        getOptionLabel={(option) => (typeof option === 'string' ? option : option.name)}
        freeSolo
        onChange={(_, value) => {
          if (value) {
            handleAddTag(value);
          }
        }}
        renderInput={(params) => <TextField {...params} placeholder="Add tag..." size="small" />}
        clearOnBlur
        selectOnFocus
        handleHomeEndKeys
      />
    </Stack>
  );
};
