#!/usr/bin/env python3
"""Add review data slots to Craftsmanship component:
- review_name_1/2/3 (text)
- review_text_1/2/3 (text)
- review_avatar_1/2/3 (image)
Also navigate carousel when review slots are focused from admin.
"""

f = "/var/www/new-bravojewellers/frontend/src/widgets/custom-page/crafts-manship/CraftsManship.tsx"
content = open(f, "r").read()
original = content

# 1. Update props type to accept review overrides
content = content.replace(
    """type CraftsManshipProps = {
  heading?: string;
  imageOverrides?: Record<string, string>;
  [key: string]: any;
};

export const CraftsManship = ({ heading, imageOverrides }: CraftsManshipProps) => {""",
    """type CraftsManshipProps = {
  heading?: string;
  review_name_1?: string; review_text_1?: string;
  review_name_2?: string; review_text_2?: string;
  review_name_3?: string; review_text_3?: string;
  imageOverrides?: Record<string, string>;
  [key: string]: any;
};

export const CraftsManship = ({
  heading,
  review_name_1, review_text_1,
  review_name_2, review_text_2,
  review_name_3, review_text_3,
  imageOverrides,
}: CraftsManshipProps) => {
  const reviewNameOverrides = [review_name_1, review_name_2, review_name_3];
  const reviewTextOverrides = [review_text_1, review_text_2, review_text_3];""")

# 2. Update the navigate slot listener to also handle review slots
content = content.replace(
    """    function onNavigateSlot(e: Event) {
      const detail = (e as CustomEvent).detail;
      if (!detail?.slot) return;
      const match = detail.slot.match(/^slide_image_(\\d+)$/);
      if (match) {
        const targetIndex = parseInt(match[1], 10) - 1;
        if (targetIndex >= 0 && targetIndex < slides.length) {
          setDirection(targetIndex > activeIndex ? 1 : -1);
          setActiveIndex(targetIndex);
        }
      }
    }""",
    """    function onNavigateSlot(e: Event) {
      const detail = (e as CustomEvent).detail;
      if (!detail?.slot) return;
      const match = detail.slot.match(/^(?:slide_image|review_name|review_text|review_avatar)_(\\d+)$/);
      if (match) {
        const targetIndex = parseInt(match[1], 10) - 1;
        if (targetIndex >= 0 && targetIndex < slides.length) {
          setDirection(targetIndex > activeIndex ? 1 : -1);
          setActiveIndex(targetIndex);
        }
      }
    }""")

# 3. Update the review rendering to use overrides and add data-slot attributes
content = content.replace(
    """          <ReviewColumn>
            <Reviewer>
              <Avatar>
                <Image
                  src={current.reviewer.avatar}
                  alt={`${current.reviewer.name} portrait`}
                  width={72}
                  height={72}
                  style={{ width: '100%', height: '100%', objectFit: 'cover' }}
                />
              </Avatar>
              <ReviewerDetails>
                <ReviewerName>{current.reviewer.name}</ReviewerName>
              </ReviewerDetails>
            </Reviewer>

            <ReviewText>
              {current.review.map((segment, idx) => (
                <React.Fragment key={segment.text}>
                  {segment.highlight ? <Highlight>{segment.text}</Highlight> : segment.text}
                  {idx !== current.review.length - 1 && ' '}
                </React.Fragment>
              ))}
            </ReviewText>
          </ReviewColumn>""",
    """          <ReviewColumn>
            <Reviewer>
              <Avatar data-slot={`review_avatar_${activeIndex + 1}`}>
                <Image
                  src={imageOverrides?.[`review_avatar_${activeIndex + 1}`] || current.reviewer.avatar}
                  alt={`${current.reviewer.name} portrait`}
                  width={72}
                  height={72}
                  style={{ width: '100%', height: '100%', objectFit: 'cover' }}
                />
              </Avatar>
              <ReviewerDetails>
                <ReviewerName data-slot={`review_name_${activeIndex + 1}`}>{reviewNameOverrides[activeIndex] || current.reviewer.name}</ReviewerName>
              </ReviewerDetails>
            </Reviewer>

            <ReviewText data-slot={`review_text_${activeIndex + 1}`}>
              {reviewTextOverrides[activeIndex]
                ? reviewTextOverrides[activeIndex]
                : current.review.map((segment, idx) => (
                    <React.Fragment key={segment.text}>
                      {segment.highlight ? <Highlight>{segment.text}</Highlight> : segment.text}
                      {idx !== current.review.length - 1 && ' '}
                    </React.Fragment>
                  ))
              }
            </ReviewText>
          </ReviewColumn>""")

if content != original:
    open(f, "w").write(content)
    print("OK: CraftsManship.tsx - added review data slots")
else:
    print("SKIP: no changes needed")
