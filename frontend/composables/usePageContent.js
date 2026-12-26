import { ref, computed } from 'vue'
import axios from 'axios'

/**
 * Loads the body content of one of the static public pages from the
 * unauthenticated API endpoint `GET /api/public/pages/{slug}`.
 *
 * The slug is the slugified post_category name:
 *     about-us | white-paper | terms-conditions | faq | privacy-policy
 *
 * Content pages (about-us, white-paper, terms-conditions, privacy-policy)
 * keep their whole body HTML in a single post, so use `content` with v-html.
 * The FAQ page stores one post per question, so use `posts`.
 *
 * Usage:
 *     const { content, loading, error, load } = usePageContent('about-us')
 *
 * `load()` runs immediately; call it again for the "Try again" button.
 */
export function usePageContent(slug) {
    const category = ref(null)
    const posts = ref([])
    const updatedAt = ref(null)
    const loading = ref(true)
    const error = ref(null)

    /** Body HTML of the page (first published post of the category). */
    const content = computed(() => {
        const first = posts.value[0]
        return first && first.content ? first.content : ''
    })

    const load = async () => {
        loading.value = true
        error.value = null

        try {
            const response = await axios.get(`/public/pages/${slug}`)
            const data = (response.data && response.data.data) || {}

            category.value = data.category || null
            posts.value = Array.isArray(data.posts) ? data.posts : []
            updatedAt.value = data.updated_at || null

            if (!posts.value.length) {
                error.value = 'This page has no published content yet.'
            }
        } catch (e) {
            posts.value = []
            error.value =
                e && e.response && e.response.status === 404
                    ? 'This page could not be found.'
                    : 'We could not load this page right now. Please try again.'
        } finally {
            loading.value = false
        }
    }

    load()

    return { category, posts, updatedAt, content, loading, error, load }
}

export default usePageContent
