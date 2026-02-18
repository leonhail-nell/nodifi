import { Divider, Stack, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import {
  useAttachIndividualMarketingTag,
  useDebounce,
  useDetachIndividualMarketingTag,
  useGetAvailableMarketingTagsForIndividual,
  useGetIndividualMarketing,
  useToggleMarketingConsent,
  useToggleStayingInTouch,
  useValidatedParams,
} from '../../../hooks';
import { MarketingSwitch } from './MarketingSwitch.component';
import { MarketingTagAutocomplete } from './MarketingTagAutocomplete.component';
import { MarketingTagItem } from './MarketingTagItem.component';

export const MarketingContent = () => {
  const { individual } = useValidatedParams(['individual']);
  const [inputValue, setInputValue] = useState('');
  const [deletingTagId, setDeletingTagId] = useState<string | null>(null);

  const debouncedFilter = useDebounce(inputValue, 300);

  const { data: marketingData } = useGetIndividualMarketing(individual);
  const { data: availableTags, isLoading: isLoadingTags } = useGetAvailableMarketingTagsForIndividual({
    individual,
    filter: debouncedFilter,
  });

  const { mutate: toggleConsent, isPending: isTogglingConsent } = useToggleMarketingConsent();
  const { mutate: toggleStayingInTouch, isPending: isTogglingStayingInTouch } = useToggleStayingInTouch();
  const { mutate: attachTag, isPending: isAttaching } = useAttachIndividualMarketingTag();
  const { mutate: detachTag } = useDetachIndividualMarketingTag();

  const handleConsentChange = useCallback(() => {
    if (isTogglingConsent) return;
    toggleConsent({ individual });
  }, [individual, isTogglingConsent, toggleConsent]);

  const handleStayInTouchChange = useCallback(() => {
    if (isTogglingStayingInTouch) return;
    toggleStayingInTouch({ individual });
  }, [individual, isTogglingStayingInTouch, toggleStayingInTouch]);

  const handleDeleteTag = useCallback(
    (tagId: string) => {
      setDeletingTagId(tagId);
      detachTag(
        { individual, marketingTag: tagId },
        {
          onSettled: () => setDeletingTagId(null),
        }
      );
    },
    [individual, detachTag]
  );

  const handleAddExistingTag = useCallback(
    (tag: App.Crm.Data.Responses.MarketingTagData) => {
      attachTag({ individual, data: tag });
      setInputValue('');
    },
    [individual, attachTag]
  );

  const handleAddNewTag = useCallback(
    (tagName: string) => {
      if (!tagName) return;

      attachTag({ individual, data: { id: '', name: tagName.trim() } });
      setInputValue('');
    },
    [individual, attachTag]
  );

  const handleInputChange = useCallback((value: string) => setInputValue(value), []);

  const existingTagNames = useMemo(
    () => marketingData?.tags.map((tag) => tag.name.toLowerCase()) || [],
    [marketingData?.tags]
  );

  return (
    <Stack spacing={2}>
      <Stack spacing={0.5}>
        <Typography variant={'h6'}>Marketing</Typography>

        <MarketingSwitch
          label={'Marketing Consent'}
          checked={marketingData?.marketingConsent ?? false}
          onChange={handleConsentChange}
        />
        <MarketingSwitch
          label={'Stay In Touch'}
          checked={marketingData?.stayingInTouch ?? false}
          onChange={handleStayInTouchChange}
        />
      </Stack>

      <Stack spacing={0.5}>
        <Typography variant={'body2'} fontWeight={600}>
          Tags
        </Typography>

        <Stack sx={{ mx: -2 }} divider={<Divider />}>
          {marketingData?.tags.map((tag) => (
            <MarketingTagItem key={tag.id} tag={tag} onDelete={handleDeleteTag} isDeleting={deletingTagId === tag.id} />
          ))}
        </Stack>

        <MarketingTagAutocomplete
          options={availableTags || []}
          existingTagNames={existingTagNames}
          isLoading={isLoadingTags}
          isDisabled={isAttaching}
          inputValue={inputValue}
          onInputChange={handleInputChange}
          onAddExistingTag={handleAddExistingTag}
          onAddNewTag={handleAddNewTag}
        />
      </Stack>
    </Stack>
  );
};
