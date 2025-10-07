import { alpha, IconButton, Theme } from '@mui/material';
import { InsightsEnumsFeedbackRating, TypeOfInsightsEnumsFeedbackRating } from '@nodifi/types';
import { forwardRef, ReactElement, useCallback } from 'react';
import { FeedbackIconMap } from '../../constants/insights';

type FeedbackButtonProps = {
  rating: TypeOfInsightsEnumsFeedbackRating;
  onClick: () => void;
  selected?: boolean;
  disabled?: boolean;
};

const FeedbackButton = forwardRef<HTMLButtonElement, FeedbackButtonProps>(
  ({ selected, disabled, rating, ...rest }, ref) => {
    const getFeedbackIcon = useCallback(
      (rating: TypeOfInsightsEnumsFeedbackRating): ReactElement => {
        const iconSet = FeedbackIconMap[rating];
        return selected ? iconSet.filled : iconSet.outlined;
      },
      [selected]
    );

    return (
      <IconButton
        ref={ref}
        size="small"
        disabled={disabled}
        sx={{
          '&:hover': {
            backgroundColor:
              rating === InsightsEnumsFeedbackRating.Helpful
                ? (theme: Theme) => alpha(theme.palette.success.main, 0.1)
                : (theme: Theme) => alpha(theme.palette.error.main, 0.1),
          },
        }}
        {...rest}
      >
        {getFeedbackIcon(rating)}
      </IconButton>
    );
  }
);

FeedbackButton.displayName = 'FeedbackButton';

export { FeedbackButton };
